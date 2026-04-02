import { registerBlockType } from '@wordpress/blocks';
import './style.scss';

/**
 * Internal dependencies
 */
import Edit from './edit';
import metadata from './block.json';

registerBlockType(metadata.name, {
    icon: {
        src: (
            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                style={{
                    fill: 'none'
                }}
                color="#1e1e1e"
            >
                <circle cx="12" cy="12" r="10" stroke="#1e1e1e" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></circle>
                <path d="M17 7L9.5 9.5L7 17L14.5 14.5L17 7Z" stroke="#1e1e1e" stroke-width="1.5" stroke-linecap="round"></path>
                <path d="M12 12V12.01" stroke="#1e1e1e" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        )
    },
    /**
     * @see ./edit.js
     */
    edit: Edit,

    /**
     * @see ./save.js
     */
    save: () => {
        return null;
    }
});
