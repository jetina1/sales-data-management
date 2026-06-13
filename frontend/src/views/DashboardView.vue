<template>
  <div>
    <h4 class="mb-4">Dashboard</h4>
    <div v-if="loading" class="text-center py-5"><div class="spinner-border text-primary"></div></div>
    <template v-else-if="stats">
      <div class="row g-3 mb-4">
        <div v-for="card in statCards" :key="card.label" class="col-md-6 col-xl-4 col-xxl-2">
          <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
              <div class="icon rounded d-flex align-items-center justify-content-center" :class="`bg-${card.color} bg-opacity-10 text-${card.color}`">
                <i :class="`bi bi-${card.icon}`"></i>
              </div>
              <div>
                <div class="text-muted small">{{ card.label }}</div>
                <div class="fs-4 fw-bold">{{ card.value.toLocaleString() }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="card stat-card h-100">
            <div class="card-header bg-white"><strong>Daily Submissions (30 days)</strong></div>
            <div class="card-body chart-wrap"><canvas ref="dailyChartRef"></canvas></div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card stat-card h-100">
            <div class="card-header bg-white"><strong>Record Status</strong></div>
            <div class="card-body chart-wrap"><canvas ref="statusChartRef"></canvas></div>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-6">
          <div class="card stat-card h-100">
            <div class="card-header bg-white"><strong>Records by Region</strong></div>
            <div class="card-body chart-wrap chart-wrap--tall"><canvas ref="regionChartRef"></canvas></div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card stat-card h-100">
            <div class="card-header bg-white"><strong>Top Districts</strong></div>
            <div class="card-body chart-wrap chart-wrap--tall"><canvas ref="districtChartRef"></canvas></div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-8">
          <div class="card stat-card h-100">
            <div class="card-header bg-white"><strong>Monthly Submissions (12 months)</strong></div>
            <div class="card-body chart-wrap"><canvas ref="monthlyChartRef"></canvas></div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card stat-card h-100">
            <div class="card-header bg-white"><strong>Top Collectors</strong></div>
            <div class="card-body chart-wrap chart-wrap--tall"><canvas ref="collectorsChartRef"></canvas></div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue'
import api from '@/api/client'
import {
  Chart,
  BarController,
  BarElement,
  DoughnutController,
  ArcElement,
  CategoryScale,
  LinearScale,
  Tooltip,
  Legend,
} from 'chart.js'

Chart.register(
  BarController,
  BarElement,
  DoughnutController,
  ArcElement,
  CategoryScale,
  LinearScale,
  Tooltip,
  Legend,
)

const COLORS = {
  primary: '#2563eb',
  success: '#16a34a',
  warning: '#ca8a04',
  danger: '#dc2626',
  info: '#0891b2',
  secondary: '#64748b',
}

const stats = ref(null)
const loading = ref(true)
const dailyChartRef = ref(null)
const statusChartRef = ref(null)
const regionChartRef = ref(null)
const districtChartRef = ref(null)
const monthlyChartRef = ref(null)
const collectorsChartRef = ref(null)
const chartInstances = []

const statCards = computed(() => stats.value ? [
  { label: 'Employees', value: stats.value.total_employees, icon: 'people', color: 'primary' },
  { label: 'Records', value: stats.value.total_records, icon: 'clipboard-data', color: 'info' },
  { label: 'Pending', value: stats.value.pending_approvals, icon: 'hourglass-split', color: 'warning' },
  { label: 'Approved', value: stats.value.approved_records, icon: 'check-circle', color: 'success' },
  { label: 'Rejected', value: stats.value.rejected_records, icon: 'x-circle', color: 'danger' },
  { label: 'Tasks', value: stats.value.pending_tasks, icon: 'list-task', color: 'secondary' },
] : [])

onMounted(async () => {
  try {
    const { data } = await api.get('/dashboard')
    stats.value = data
    await nextTick()
    renderCharts()
  } finally {
    loading.value = false
  }
})

onUnmounted(() => {
  chartInstances.forEach((c) => c.destroy())
})

function createChart(canvas, config) {
  if (!canvas) return
  const chart = new Chart(canvas, config)
  chartInstances.push(chart)
}

function barOptions(horizontal = false) {
  return {
    responsive: true,
    maintainAspectRatio: false,
    indexAxis: horizontal ? 'y' : 'x',
    plugins: {
      legend: { display: false },
      tooltip: { mode: 'index', intersect: false },
    },
    scales: horizontal
      ? {
          x: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
          y: { grid: { display: false } },
        }
      : {
          x: { grid: { display: false } },
          y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
        },
  }
}

function formatDate(dateStr) {
  const d = new Date(dateStr)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })
}

function formatMonth(year, month) {
  return new Date(year, month - 1).toLocaleDateString('en-US', { month: 'short', year: '2-digit' })
}

function renderCharts() {
  if (!stats.value) return

  chartInstances.splice(0).forEach((c) => c.destroy())

  const daily = stats.value.daily_submissions ?? []
  createChart(dailyChartRef.value, {
    type: 'bar',
    data: {
      labels: daily.map((d) => formatDate(d.date)),
      datasets: [{
        label: 'Submissions',
        data: daily.map((d) => d.count),
        backgroundColor: COLORS.primary,
        borderRadius: 4,
      }],
    },
    options: barOptions(),
  })

  createChart(statusChartRef.value, {
    type: 'doughnut',
    data: {
      labels: ['Pending', 'Approved', 'Rejected'],
      datasets: [{
        data: [
          stats.value.pending_approvals,
          stats.value.approved_records,
          stats.value.rejected_records,
        ],
        backgroundColor: [COLORS.warning, COLORS.success, COLORS.danger],
        borderWidth: 0,
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '60%',
      plugins: {
        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 16 } },
      },
    },
  })

  const regions = stats.value.records_by_region ?? []
  createChart(regionChartRef.value, {
    type: 'bar',
    data: {
      labels: regions.map((r) => r.name),
      datasets: [{
        label: 'Records',
        data: regions.map((r) => r.count),
        backgroundColor: COLORS.info,
        borderRadius: 4,
      }],
    },
    options: barOptions(),
  })

  const districts = stats.value.records_by_district ?? []
  createChart(districtChartRef.value, {
    type: 'bar',
    data: {
      labels: districts.map((d) => d.name),
      datasets: [{
        label: 'Records',
        data: districts.map((d) => d.count),
        backgroundColor: COLORS.secondary,
        borderRadius: 4,
      }],
    },
    options: barOptions(true),
  })

  const monthly = stats.value.monthly_stats ?? []
  createChart(monthlyChartRef.value, {
    type: 'bar',
    data: {
      labels: monthly.map((m) => formatMonth(m.year, m.month)),
      datasets: [{
        label: 'Submissions',
        data: monthly.map((m) => m.count),
        backgroundColor: COLORS.primary,
        borderRadius: 4,
      }],
    },
    options: barOptions(),
  })

  const collectors = stats.value.top_collectors ?? []
  createChart(collectorsChartRef.value, {
    type: 'bar',
    data: {
      labels: collectors.map((c) => c.name),
      datasets: [
        {
          label: 'Approved',
          data: collectors.map((c) => c.approved),
          backgroundColor: COLORS.success,
          borderRadius: 4,
        },
        {
          label: 'Total',
          data: collectors.map((c) => c.total),
          backgroundColor: 'rgba(37, 99, 235, 0.35)',
          borderRadius: 4,
        },
      ],
    },
    options: {
      ...barOptions(true),
      plugins: {
        legend: { position: 'bottom', labels: { boxWidth: 12 } },
        tooltip: { mode: 'index', intersect: false },
      },
    },
  })
}
</script>

<style scoped>
.icon {
  width: 48px;
  height: 48px;
  font-size: 1.25rem;
  flex-shrink: 0;
}

.chart-wrap {
  position: relative;
  height: 280px;
}

.chart-wrap--tall {
  height: 320px;
}
</style>
