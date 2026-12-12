// Inicio de SMsoftware: "Tu página se arma sola" con el motor de Scroll Craft.
// El motor publica el avance de cada sección fija en --sc-p (0 a 1); con ese avance se decide
// en qué paso va la página de ejemplo del celular (1 a 4).
import './motor/scrollcraft.js';

const escena = document.querySelector('[data-arma]');

if (escena) {
    const escenario = escena.querySelector('[data-sc-stage]');
    const pasos = Array.from(escena.querySelectorAll('[data-paso]'));
    const linea = escena.querySelector('[data-linea]');
    const contador = escena.querySelector('[data-contador-paso]');

    const ponerPaso = (paso) => {
        for (let n = 1; n <= 4; n++) {
            escenario.classList.toggle(`p${n}`, n <= paso);
        }
        pasos.forEach((li) => {
            const n = Number(li.dataset.paso);
            li.classList.toggle('activo', n === Math.max(paso, 1));
            li.classList.toggle('hecho', n < paso);
        });
        if (contador) {
            contador.textContent = `Paso ${Math.max(paso, 1)} de 4`;
        }
    };

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        // Sin animación: la página terminada y los cuatro pasos, sin espacio extra de scroll
        escena.classList.add('quieta');
        escena.removeAttribute('data-sc-act');
        escena.removeAttribute('data-sc-span');
        ponerPaso(4);
        pasos.forEach((li) => {
            li.classList.remove('activo');
            li.classList.add('hecho');
        });
    } else {
        // Dónde empieza cada paso dentro del avance de la sección
        const cortes = [0.06, 0.3, 0.52, 0.74];
        let visible = false;
        let pasoActual = -1;
        let ultimo = -1;

        const pintar = () => {
            if (!visible) {
                return;
            }
            const p = parseFloat(escena.style.getPropertyValue('--sc-p')) || 0;
            if (Math.abs(p - ultimo) > 0.0005) {
                ultimo = p;
                const paso = cortes.filter((c) => p >= c).length;
                if (paso !== pasoActual) {
                    pasoActual = paso;
                    ponerPaso(paso);
                }
                // La línea de la lista avanza con el scroll
                if (linea) {
                    linea.style.transform = `scaleY(${Math.min(1, Math.max(0, (p - 0.06) / 0.7)).toFixed(4)})`;
                }
            }
            requestAnimationFrame(pintar);
        };

        ponerPaso(0);
        new IntersectionObserver((entradas) => {
            const antes = visible;
            visible = entradas[0].isIntersecting;
            if (visible && !antes) {
                requestAnimationFrame(pintar);
            }
        }, { rootMargin: '100px 0px' }).observe(escena);
    }
}

window.ScrollCraft?.mount(document.body);
