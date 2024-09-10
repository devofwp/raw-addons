import { render } from '@wordpress/element';
import Settings from './Settings';

wp.domReady(function () {
    setTimeout(function () {

        const toolbar = document.querySelector("#raw-settings");

        // Ensure the element exists before rendering
        if (toolbar) {
            // Render the Settings component using JSX
            render(<Settings />, toolbar);
        } else {
            console.error("#raw-settings element not found.");
        }
    }, 400);
});
