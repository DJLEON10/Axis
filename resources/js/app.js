import './bootstrap';
import { createApp } from 'vue';
import TrackerApp from './components/TrackerApp.vue';
import MapApp from './components/MapApp.vue';

console.log('📍 app.js cargado');

// Función para montar componentes cuando el DOM esté listo
function mountComponents() {
    console.log('🔍 Buscando elementos para montar...');
    
    // Montar TrackerApp (LocationTracker)
    const trackerEl = document.getElementById('location-tracker-app');
    if (trackerEl) {
        console.log('✅ Elemento #location-tracker-app encontrado, montando...');
        try {
            const appTracker = createApp(TrackerApp);
            appTracker.mount('#location-tracker-app');
            console.log('✅ TrackerApp montado exitosamente');
        } catch (error) {
            console.error('❌ Error montando TrackerApp:', error);
        }
    } else {
        console.log('⚠️ Elemento #location-tracker-app NO encontrado');
    }

    // Montar MapApp (LiveMap)
    const mapEl = document.getElementById('live-map-app');
    if (mapEl) {
        console.log('✅ Elemento #live-map-app encontrado, montando...');
        try {
            const appMap = createApp(MapApp);
            appMap.mount('#live-map-app');
            console.log('✅ MapApp montado exitosamente');
        } catch (error) {
            console.error('❌ Error montando MapApp:', error);
        }
    } else {
        console.log('⚠️ Elemento #live-map-app NO encontrado');
    }
}

// Esperar a que el DOM esté completamente listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        console.log('📄 DOMContentLoaded disparado');
        mountComponents();
    });
} else {
    console.log('📄 DOM ya está listo');
    mountComponents();
}

// También intentar montar cuando el documento esté completamente cargado
window.addEventListener('load', () => {
    console.log('🚀 Página completamente cargada');
    // Validar que esté montado
    if (!document.querySelector('#location-tracker-app > *') && document.querySelector('#location-tracker-app')) {
        console.log('⚠️ TrackerApp aún no montado, intentando de nuevo...');
        mountComponents();
    }
    if (!document.querySelector('#live-map-app > *') && document.querySelector('#live-map-app')) {
        console.log('⚠️ MapApp aún no montado, intentando de nuevo...');
        mountComponents();
    }
});
