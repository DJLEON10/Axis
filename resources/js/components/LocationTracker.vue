<template>
  <div class="location-tracker-wrapper">
    <!-- Status Alert -->
    <div class="status-alert" :class="statusClass">
      <div class="status-icon">{{ statusIcon }}</div>
      <div class="status-text">
        <div class="status-title">{{ statusText }}</div>
        <div v-if="isTracking" class="status-coords">
          📍 {{ latitude.toFixed(6) }} / {{ longitude.toFixed(6) }}
        </div>
      </div>
    </div>

    <!-- Main Buttons -->
    <div class="button-container">
      <button 
        @click="startTracking" 
        :disabled="isTracking"
        class="action-btn start-btn"
      >
        <span class="btn-icon">🎯</span>
        <span class="btn-text">Iniciar</span>
      </button>
      <button 
        @click="stopTracking" 
        :disabled="!isTracking"
        class="action-btn stop-btn"
      >
        <span class="btn-icon">⏹</span>
        <span class="btn-text">Detener</span>
      </button>
    </div>

    <!-- Location Details -->
    <div v-if="isTracking" class="location-details">
      <div class="detail-section">
        <div class="detail-row">
          <span class="detail-label">📍 Latitud:</span>
          <span class="detail-value">{{ latitude.toFixed(8) }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">📍 Longitud:</span>
          <span class="detail-value">{{ longitude.toFixed(8) }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">📏 Precisión:</span>
          <span class="detail-value">±{{ accuracy }} m</span>
        </div>
      </div>

      <div class="detail-section">
        <div class="detail-row">
          <span class="detail-label">🚗 Velocidad:</span>
          <span class="detail-value">{{ speed }} km/h</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">🧭 Dirección:</span>
          <span class="detail-value">{{ heading }}°</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">📱 Dispositivo:</span>
          <span class="detail-value">{{ deviceName }}</span>
        </div>
      </div>

      <div class="update-info">
        <div class="timestamp">⏰ {{ lastUpdate }}</div>
        <div class="update-count">✅ {{ updateCount }} actualizaciones</div>
      </div>
    </div>

    <!-- Error Message -->
    <div v-if="errorMessage" class="error-alert">
      {{ errorMessage }}
    </div>

    <!-- Permission Info -->
    <div v-if="!isTracking && !errorMessage" class="info-box">
      <div class="info-title">ℹ️ Cómo usar:</div>
      <ul class="info-list">
        <li>Haz clic en "🎯 Iniciar"</li>
        <li>Permite el acceso a tu ubicación</li>
        <li>Tu ubicación se compartirá en el mapa</li>
      </ul>
    </div>
  </div>
</template>

<script>
export default {
  name: 'LocationTracker',
  data() {
    return {
      isTracking: false,
      latitude: 0,
      longitude: 0,
      accuracy: 0,
      speed: 0,
      heading: 0,
      deviceName: 'Desktop',
      errorMessage: '',
      lastUpdate: '',
      updateCount: 0,
      watchId: null,
      updateInterval: 10000,
      lastUpdateTime: 0,
    }
  },
  computed: {
    statusClass() {
      if (!this.isTracking) return 'status-inactive'
      if (this.accuracy < 50) return 'status-success'
      if (this.accuracy < 100) return 'status-warning'
      return 'status-danger'
    },
    statusIcon() {
      if (!this.isTracking) return '⭕'
      if (this.accuracy < 50) return '✅'
      if (this.accuracy < 100) return '⚠️'
      return '❌'
    },
    statusText() {
      if (!this.isTracking) return 'No compartiendo ubicación'
      if (this.accuracy < 50) return 'Ubicación Precisa'
      if (this.accuracy < 100) return 'Ubicación Normal'
      return 'Ubicación Imprecisa'
    }
  },
  mounted() {
    if (navigator.userAgent.includes('iPhone') || navigator.userAgent.includes('iPad')) {
      this.deviceName = 'iPhone'
    } else if (navigator.userAgent.includes('Android')) {
      this.deviceName = 'Android'
    }
  },
  methods: {
    startTracking() {
      this.errorMessage = ''

      if (!navigator.geolocation) {
        this.errorMessage = '❌ Tu navegador no soporta geolocalización'
        return
      }

      this.isTracking = true

      const options = {
        enableHighAccuracy: true,
        timeout: 15000,
        maximumAge: 0
      }

      this.watchId = navigator.geolocation.watchPosition(
        (position) => this.handlePositionSuccess(position),
        (error) => this.handlePositionError(error),
        options
      )
    },
    handlePositionSuccess(position) {
      const coords = position.coords

      this.latitude = coords.latitude
      this.longitude = coords.longitude
      this.accuracy = Math.round(coords.accuracy)
      this.speed = coords.speed ? Math.round(coords.speed * 3.6) : 0
      this.heading = coords.heading ? Math.round(coords.heading) : 0

      this.lastUpdate = new Date().toLocaleTimeString('es-ES', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      })

      const now = Date.now()
      if (now - this.lastUpdateTime >= this.updateInterval) {
        this.sendLocationToServer()
        this.lastUpdateTime = now
      }
    },
    handlePositionError(error) {
      this.isTracking = false
      const messages = {
        1: '❌ Permiso denegado. Habilita geolocalización.',
        2: '❌ No se pudo obtener ubicación.',
        3: '❌ Tiempo de espera agotado.'
      }
      this.errorMessage = messages[error.code] || '❌ Error desconocido'
    },
    async sendLocationToServer() {
      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || ''
        
        const response = await fetch('/api/locations/update', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({
            latitude: this.latitude,
            longitude: this.longitude,
            accuracy: this.accuracy,
            speed: this.speed,
            heading: this.heading,
            device_name: this.deviceName,
          })
        })

        if (response.ok) {
          this.updateCount++
          console.log('✅ Ubicación enviada')
        } else {
          console.error('Error response:', response.status)
        }
      } catch (error) {
        console.error('❌ Error:', error)
      }
    },
    stopTracking() {
      if (this.watchId !== null) {
        navigator.geolocation.clearWatch(this.watchId)
        this.watchId = null
      }

      this.isTracking = false

      fetch('/api/locations/stop', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
        }
      }).catch(error => console.error('Error:', error))
    }
  },
  beforeUnmount() {
    this.stopTracking()
  }
}
</script>

<style scoped>
* {
  box-sizing: border-box;
}

.location-tracker-wrapper {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  padding: 1rem;
  height: 100%;
  width: 100%;
  background: linear-gradient(135deg, #f5f7fa 0%, #f9fbfc 100%);
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
}

/* Status Alert */
.status-alert {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.25rem;
  border-radius: 12px;
  font-size: 1.1rem;
  font-weight: 600;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

.status-icon {
  font-size: 2rem;
  flex-shrink: 0;
}

.status-text {
  flex: 1;
}

.status-title {
  font-size: 1rem;
  font-weight: 700;
  margin-bottom: 0.25rem;
}

.status-coords {
  font-size: 0.85rem;
  font-weight: 400;
  opacity: 0.9;
}

.status-inactive {
  background: #e8eaed;
  color: #5f6368;
}

.status-success {
  background: #81c995;
  color: white;
}

.status-warning {
  background: #fbb81c;
  color: white;
}

.status-danger {
  background: #f28482;
  color: white;
}

/* Button Container */
.button-container {
  display: flex;
  gap: 0.75rem;
  justify-content: center;
  flex-wrap: wrap;
}

.action-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  flex: 1;
  min-width: 120px;
  padding: 1rem;
  border: none;
  border-radius: 10px;
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.action-btn:active:not(:disabled) {
  transform: scale(0.98);
}

.action-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.start-btn {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.start-btn:active:not(:disabled) {
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.stop-btn {
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  color: white;
}

.stop-btn:active:not(:disabled) {
  box-shadow: 0 4px 12px rgba(245, 87, 108, 0.4);
}

.btn-icon {
  font-size: 1.5rem;
}

.btn-text {
  font-size: 0.95rem;
}

/* Location Details */
.location-details {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  padding: 1rem;
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.detail-section {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.detail-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem;
  background: #f5f7fa;
  border-radius: 8px;
  font-size: 0.95rem;
}

.detail-label {
  font-weight: 600;
  color: #333;
  flex: 0 0 40%;
}

.detail-value {
  font-family: 'Courier New', monospace;
  font-weight: 700;
  color: #667eea;
  text-align: right;
  flex: 1;
}

.update-info {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  padding: 0.75rem;
  background: #f0f4ff;
  border-radius: 8px;
  font-size: 0.9rem;
  text-align: center;
  color: #333;
}

.timestamp {
  font-weight: 600;
}

.update-count {
  font-weight: 600;
  color: #28a745;
}

/* Error Alert */
.error-alert {
  padding: 1rem;
  background: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
  border-radius: 10px;
  font-weight: 600;
  text-align: center;
}

/* Info Box */
.info-box {
  padding: 1rem;
  background: #d1ecf1;
  color: #0c5460;
  border: 1px solid #bee5eb;
  border-radius: 10px;
}

.info-title {
  font-weight: 700;
  margin-bottom: 0.75rem;
  font-size: 1rem;
}

.info-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.info-list li {
  padding: 0.5rem 0;
  padding-left: 1.5rem;
  position: relative;
  font-size: 0.95rem;
}

.info-list li::before {
  content: '→';
  position: absolute;
  left: 0;
  font-weight: 700;
}

/* Mobile Optimization */
@media (max-width: 600px) {
  .location-tracker-wrapper {
    padding: 0.75rem;
    gap: 0.75rem;
  }

  .status-alert {
    padding: 1rem;
  }

  .button-container {
    gap: 0.5rem;
  }

  .action-btn {
    min-width: 100px;
    padding: 0.9rem;
    font-size: 0.95rem;
  }

  .btn-icon {
    font-size: 1.25rem;
  }

  .detail-row {
    padding: 0.6rem;
    font-size: 0.9rem;
  }

  .detail-label {
    flex: 0 0 50%;
  }
}
</style>
