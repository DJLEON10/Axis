<template>
  <div class="map-container">
    <div class="connection-status" :class="connectionClass">
      <span v-if="isConnected" class="pulse"></span>
      {{ isConnected ? '🟢 En tiempo real' : '🔄 Polling' }}
      ({{ activeLocations.length }} usuarios)
    </div>

    <div id="liveMap" style="height: 600px; width: 100%; border-radius: 8px; overflow: hidden;"></div>

    <div class="users-panel mt-3">
      <h5>👥 Usuarios en vivo ({{ activeLocations.length }})</h5>
      <div class="users-list">
        <div
          v-for="location in activeLocations"
          :key="location.user_id"
          class="user-item p-2 mb-2 border-start ps-3"
          :style="{ borderColor: getColorForUser(location.user_id) }"
          @click="centerMapOnUser(location)"
          style="cursor: pointer; transition: all 0.3s;"
        >
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <strong>{{ location.user_name }}</strong>
              <br>
              <small class="text-muted">
                {{ location.latitude.toFixed(6) }}, {{ location.longitude.toFixed(6) }}
                <br>
                Precisión: ±{{ location.accuracy }} m
              </small>
            </div>
            <div class="text-end">
              <small v-if="location.device_name" class="badge bg-info">
                {{ location.device_name }}
              </small>
              <br>
              <small class="text-muted">{{ formatTime(location.timestamp) }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

export default {
  name: 'LiveMap',
  data() {
    return {
      map: null,
      markers: {},
      activeLocations: [],
      isConnected: false,
      userColors: {},
      colorIndex: 0,
      pollingInterval: null,
      colors: ['#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E2']
    }
  },
  computed: {
    connectionClass() {
      return this.isConnected ? 'connected' : 'disconnected'
    }
  },
  mounted() {
    this.initMap()
    this.loadInitialLocations()
    this.setupBroadcasting()
    
    this.pollingInterval = setInterval(() => {
      this.loadInitialLocations()
    }, 5000)
  },
  methods: {
    initMap() {
      this.map = L.map('liveMap').setView([8.2371, -73.3562], 14)

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19,
        opacity: 0.8
      }).addTo(this.map)

      delete L.Icon.Default.prototype._getIconUrl
      L.Icon.Default.mergeOptions({
        iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
        iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
      })
    },

    setupBroadcasting() {
      if (window.Echo && window.Echo.channel) {
        try {
          window.Echo.channel('locations').listen('LocationUpdated', (event) => {
            console.log('📍 Ubicación recibida:', event)
            this.updateMarker(event.data)
            this.isConnected = true
          })
        } catch (error) {
          console.warn('⚠️ Echo no disponible:', error)
          this.isConnected = false
        }
      } else {
        console.warn('⚠️ Usando polling cada 5 segundos')
        this.isConnected = false
      }
    },

    async loadInitialLocations() {
      try {
        const response = await fetch('/api/locations/active', {
          headers: {
            'Authorization': `Bearer ${this.getAuthToken()}`
          }
        })

        if (response.ok) {
          const data = await response.json()
          this.activeLocations = data.data

          data.data.forEach(location => {
            this.updateMarker(location)
          })
        }
      } catch (error) {
        console.error('Error cargando ubicaciones:', error)
      }
    },

    updateMarker(location) {
      const markerId = `user-${location.user_id}`
      const color = this.getColorForUser(location.user_id)

      const markerHtml = `
        <div style="
          background-color: ${color};
          width: 30px;
          height: 30px;
          border-radius: 50%;
          border: 3px solid white;
          box-shadow: 0 2px 8px rgba(0,0,0,0.3);
          display: flex;
          align-items: center;
          justify-content: center;
          color: white;
          font-weight: bold;
          font-size: 14px;
        ">
          🚗
        </div>
      `

      const icon = L.divIcon({
        html: markerHtml,
        className: 'custom-marker',
        iconSize: [30, 30],
        iconAnchor: [15, 15],
        popupAnchor: [0, -15]
      })

      if (this.markers[markerId]) {
        this.markers[markerId].setLatLng([location.latitude, location.longitude])
        this.markers[markerId].setIcon(icon)
        this.markers[markerId].setPopupContent(this.getPopupContent(location))
      } else {
        const marker = L.marker([location.latitude, location.longitude], { icon })
          .addTo(this.map)

        marker.bindPopup(this.getPopupContent(location))
        this.markers[markerId] = marker
      }

      const circleId = `circle-${location.user_id}`
      const circle = L.circle([location.latitude, location.longitude], {
        radius: location.accuracy || 10,
        color: color,
        fill: true,
        fillColor: color,
        fillOpacity: 0.1,
        weight: 2,
        opacity: 0.6,
        dashArray: '5, 5'
      }).addTo(this.map)

      if (this.markers[circleId]) {
        this.map.removeLayer(this.markers[circleId])
      }
      this.markers[circleId] = circle
    },

    getPopupContent(location) {
      return `
        <div style="min-width: 250px;">
          <h6>${location.user_name}</h6>
          <p><strong>Email:</strong> ${location.user_email}</p>
          <p><strong>Ubicación:</strong> ${location.latitude.toFixed(6)}, ${location.longitude.toFixed(6)}</p>
          <p><strong>Precisión:</strong> ±${location.accuracy} m</p>
          ${location.speed ? `<p><strong>Velocidad:</strong> ${location.speed} km/h</p>` : ''}
          ${location.device_name ? `<p><strong>Dispositivo:</strong> ${location.device_name}</p>` : ''}
          <p><strong>Hora:</strong> ${this.formatTime(location.timestamp)}</p>
        </div>
      `
    },

    getColorForUser(userId) {
      if (!this.userColors[userId]) {
        this.userColors[userId] = this.colors[this.colorIndex % this.colors.length]
        this.colorIndex++
      }
      return this.userColors[userId]
    },

    centerMapOnUser(location) {
      this.map.flyTo([location.latitude, location.longitude], 17, {
        duration: 1.5
      })
    },

    formatTime(timestamp) {
      return new Date(timestamp).toLocaleTimeString('es-CO', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      })
    },

    getAuthToken() {
      return document.querySelector('meta[name="api-token"]')?.content || ''
    }
  },

  beforeUnmount() {
    if (this.pollingInterval) {
      clearInterval(this.pollingInterval)
    }
    if (window.Echo) {
      window.Echo.leave('locations')
    }
  }
}
</script>

<style scoped>
.map-container {
  padding: 20px;
  background-color: #f8f9fa;
  border-radius: 8px;
}

.connection-status {
  display: inline-block;
  padding: 8px 16px;
  border-radius: 20px;
  margin-bottom: 15px;
  font-weight: 500;
  font-size: 14px;
  background-color: white;
  border: 2px solid #ccc;
}

.connection-status.connected {
  border-color: #28a745;
  background-color: #d4edda;
  color: #155724;
}

.connection-status.disconnected {
  border-color: #dc3545;
  background-color: #f8d7da;
  color: #721c24;
}

.pulse {
  display: inline-block;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background-color: currentColor;
  margin-right: 8px;
  animation: pulse 1.5s ease-in-out infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}

.users-panel {
  background-color: white;
  padding: 15px;
  border-radius: 8px;
  max-height: 300px;
  overflow-y: auto;
}

.user-item:hover {
  background-color: #f8f9fa;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.users-list {
  max-height: 400px;
  overflow-y: auto;
}
</style>
