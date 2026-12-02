import React from 'react';
import { createRoot } from 'react-dom/client';
import BaganOrganisasi from './components/BaganOrganisasi';

document.addEventListener('DOMContentLoaded', () => {
    const baganRoot = document.getElementById('bagan-organisasi-root');
    if (baganRoot) {
        const root = createRoot(baganRoot);
        root.render(
            <React.StrictMode>
                <BaganOrganisasi />
            </React.StrictMode>
        );
    }
});
