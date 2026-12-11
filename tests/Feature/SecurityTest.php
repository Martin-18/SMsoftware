<?php

use App\Mail\AdminLoginAlert;
use App\Mail\ContactNotification;
use App\Models\Contact;
use App\Models\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// ─── En las direcciones del panel no aparecen números que se puedan adivinar

test('admin urls use a random code instead of the database id', function () {
    $contact = Contact::factory()->create();
    $service = Service::factory()->create();

    expect(Str::isUlid($contact->public_id))->toBeTrue()
        ->and(Str::isUlid($service->public_id))->toBeTrue()
        ->and(route('admin.contacts.show', $contact))->toEndWith('/admin/contacts/'.$contact->public_id)
        ->and(route('admin.services.show', $service))->toEndWith('/admin/services/'.$service->public_id);
});

test('guessing a numeric id in an admin url finds nothing', function () {
    $contact = Contact::factory()->create();
    $service = Service::factory()->create();

    $this->withSession(['admin_logged_in' => true])->get('/admin/contacts/'.$contact->id)->assertNotFound();
    $this->withSession(['admin_logged_in' => true])->get('/admin/services/'.$service->id)->assertNotFound();
});

// ─── Adivinar la contraseña del administrador

test('the admin password can be stored as a hash', function () {
    config(['app.admin_password' => null, 'app.admin_password_hash' => Hash::make('clave-larga-de-prueba')]);

    $this->post(route('admin.login.post'), ['password' => 'clave-larga-de-prueba'])
        ->assertRedirect(route('admin.services'));
});

test('a wrong password is rejected when the password is hashed', function () {
    config(['app.admin_password' => null, 'app.admin_password_hash' => Hash::make('clave-larga-de-prueba')]);

    $this->post(route('admin.login.post'), ['password' => 'otra-clave'])
        ->assertSessionHasErrors('password');

    expect(session('admin_logged_in'))->toBeNull();
});

test('after many failed attempts in a day the login is locked even with the right password', function () {
    config(['app.admin_password' => 'clave-correcta', 'app.admin_password_hash' => null]);

    for ($i = 0; $i < 20; $i++) {
        RateLimiter::hit('admin-login-day:127.0.0.1', 86400);
    }

    $this->post(route('admin.login.post'), ['password' => 'clave-correcta'])
        ->assertSessionHasErrors('password');

    expect(session('admin_logged_in'))->toBeNull();
});

test('every successful admin login sends an alert email', function () {
    Mail::fake();
    config(['app.admin_password' => 'clave-correcta', 'app.admin_password_hash' => null]);

    $this->post(route('admin.login.post'), ['password' => 'clave-correcta']);

    Mail::assertSent(AdminLoginAlert::class, fn (AdminLoginAlert $mail) => $mail->hasTo(config('mail.from.address')));
});

// ─── Meter un script en el nombre o en el mensaje

test('a name with a script tag is rejected by the contact form', function () {
    Mail::fake();

    $this->post(route('contact.store'), validContactData(['name' => '<script>alert(1)</script>']))
        ->assertSessionHasErrors('name');

    expect(Contact::count())->toBe(0);
});

test('a script in the message is shown as plain text to the admin and in the email', function () {
    $contact = Contact::factory()->create(['message' => '<script>alert("xss")</script> hola']);

    $this->withSession(['admin_logged_in' => true])
        ->get(route('admin.contacts.show', $contact))
        ->assertDontSee('<script>alert("xss")</script>', false)
        ->assertSee('&lt;script&gt;', false);

    expect((new ContactNotification($contact))->render())
        ->not->toContain('<script>alert("xss")</script>')
        ->toContain('&lt;script&gt;');
});

// ─── Subir algo que no es una foto

test('a php file disguised as a jpg is rejected', function () {
    // Archivo real (no el falso de Laravel), para que el servidor revise su contenido como en producción.
    // El código es inofensivo a propósito: el antivirus de Windows bloquea archivos con código de ataque real.
    $path = storage_path('framework/testing/foto-disfrazada.jpg');
    File::ensureDirectoryExists(dirname($path));
    file_put_contents($path, '<?php echo "archivo php disfrazado"; ?>');
    $fake = new UploadedFile($path, 'foto.jpg', 'image/jpeg', null, true);
    Storage::fake('public');

    $this->withSession(['admin_logged_in' => true])
        ->post(route('admin.services.store'), [
            'title' => 'Servicio',
            'description' => 'Descripción del servicio.',
            'category' => 'diseno',
            'image' => $fake,
        ])
        ->assertSessionHasErrors('image');

    expect(Service::count())->toBe(0);

    File::delete($path);
});

test('php files cannot run inside the public uploads folder', function () {
    expect(file_get_contents(storage_path('app/public/.htaccess')))
        ->toContain('php_flag engine off')
        ->toContain('Require all denied');
});

// ─── Escribir consultas SQL en los campos

test('sql typed into the contact form is saved as plain text and nothing breaks', function () {
    Mail::fake();
    $sql = "Hola'); DROP TABLE contacts; -- y SELECT * FROM users WHERE '1'='1";

    $this->post(route('contact.store'), validContactData(['message' => $sql]))
        ->assertRedirect(route('contact'));

    expect(Contact::sole()->message)->toBe($sql)
        ->and(Contact::count())->toBe(1);
});

// ─── Mandar campos de más para darse permisos

test('extra fields sent with the contact form are ignored', function () {
    Mail::fake();

    $this->post(route('contact.store'), validContactData([
        'read' => '1',
        'id' => '999',
        'public_id' => '01ARZ3NDEKTSV4RRFFQ69G5FAV',
        'privacy_accepted_at' => '2000-01-01 00:00:00',
    ]));

    $contact = Contact::sole();
    expect($contact->read)->toBeFalse()
        ->and($contact->id)->not->toBe(999)
        ->and($contact->public_id)->not->toBe('01ARZ3NDEKTSV4RRFFQ69G5FAV')
        ->and($contact->privacy_accepted_at->year)->toBe(now()->year);
});

// ─── Comando para cifrar la contraseña del panel

test('the admin hash command prints a hash of the typed password', function () {
    $this->artisan('admin:hash')
        ->expectsQuestion('Escribe la nueva contraseña del panel (no se verá mientras escribes)', 'una-clave-larga-y-segura')
        ->expectsQuestion('Escríbela otra vez', 'una-clave-larga-y-segura')
        ->expectsOutputToContain("ADMIN_PASSWORD_HASH='\$2y\$")
        ->assertSuccessful();
});

test('the admin hash command rejects short or mismatched passwords', function () {
    $this->artisan('admin:hash')
        ->expectsQuestion('Escribe la nueva contraseña del panel (no se verá mientras escribes)', 'corta')
        ->assertFailed();

    $this->artisan('admin:hash')
        ->expectsQuestion('Escribe la nueva contraseña del panel (no se verá mientras escribes)', 'una-clave-larga-y-segura')
        ->expectsQuestion('Escríbela otra vez', 'otra-clave-larga-distinta')
        ->assertFailed();
});
