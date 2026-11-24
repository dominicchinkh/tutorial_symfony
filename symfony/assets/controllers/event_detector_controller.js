// Used by templates/components/Button/EventEmitter.html.twig
// via stimulus_controller('event_detector').

// Rendered from templates/template/component/index.html.twig
// as <twig:Button:EventEmitter /> (src/Twig/Components/Button/EventEmitter.php).

import { Controller } from '@hotwired/stimulus';

export default class extends Controller {

    initialize() {
        window.addEventListener('product:created', (event) => {
            console.log(`${event.type} triggered with price: ${event.detail.price}`)
    });
    }
}
