<script setup lang="ts">
import type { EventType, Stats } from '~/types/analytics'

const { sendEvent, getStats } = useAnalytics()

const stats = ref<Stats | null>(null)
const loading = ref(false)

const buttons: { type: EventType; label: string }[] = [
  { type: 'page_view', label: 'Page View' },
  { type: 'cta_click', label: 'CTA Click' },
  { type: 'form_submit', label: 'Form Submit' },
]

async function refresh() {
  stats.value = await getStats()
}

async function track(type: EventType) {
  loading.value = true
  try {
    await sendEvent(type)
    await refresh()
  } finally {
    loading.value = false
  }
}

let interval: ReturnType<typeof setInterval>

onMounted(() => {
  refresh()
  interval = setInterval(refresh, 5000)
})

onUnmounted(() => clearInterval(interval))
</script>

<template>
  <main class="container">
    <div class="buttons">
      <button
          v-for="btn in buttons"
          :key="btn.type"
          :disabled="loading"
          @click="track(btn.type)"
      >
        {{ btn.label }}
      </button>
    </div>

    <section v-if="stats" class="stats">
      <h2>Today's Stats ({{ stats.date }})</h2>

      <table>
        <thead>
        <tr>
          <th>Event Type</th>
          <th>Count</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="btn in buttons" :key="btn.type">
          <td>{{ btn.label }}</td>
          <td>{{ stats.counts[btn.type] }}</td>
        </tr>
        <tr class="total">
          <td><strong>Total</strong></td>
          <td><strong>{{ stats.total }}</strong></td>
        </tr>
        </tbody>
      </table>
    </section>
  </main>
</template>

<style scoped>
.container {
  max-width: 600px;
  margin: 2rem auto;
  padding: 1rem;
  font-family: system-ui, -apple-system, sans-serif;
}

.buttons {
  display: flex;
  gap: 0.75rem;
  justify-content: center;
  margin-bottom: 2rem;
}

button {
  padding: 0.625rem 1.25rem;
  font-size: 0.95rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  background: #007bff;
  color: white;
  cursor: pointer;
}

button:hover:not(:disabled) {
  background: #0056b3;
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.stats {
  border: 1px solid #ddd;
  border-radius: 4px;
  padding: 1.5rem;
  background: #f9f9f9;
}

.stats h2 {
  margin: 0 0 1rem;
  font-size: 1.25rem;
}

table {
  width: 100%;
  border-collapse: collapse;
  background: white;
}

th, td {
  padding: 0.75rem;
  text-align: left;
  border: 1px solid #ddd;
}

th {
  background: #f5f5f5;
  font-weight: 600;
}

td {
  font-size: 0.95rem;
}

.total {
  background: #f0f8ff;
}

.total td {
  font-size: 1.1rem;
}
</style>