import { ref } from 'vue'
import api from '@/api/client'

export function useGeography() {
  const regions = ref([])
  const zones = ref([])
  const districts = ref([])
  const kebeles = ref([])

  async function loadRegions() {
    const { data } = await api.get('/geography/regions')
    regions.value = data
  }

  async function loadZones(regionId) {
    zones.value = []
    districts.value = []
    kebeles.value = []
    if (!regionId) return
    const { data } = await api.get(`/geography/regions/${regionId}/zones`)
    zones.value = data
  }

  async function loadDistricts(zoneId) {
    districts.value = []
    kebeles.value = []
    if (!zoneId) return
    const { data } = await api.get(`/geography/zones/${zoneId}/districts`)
    districts.value = data
  }

  async function loadKebeles(districtId) {
    kebeles.value = []
    if (!districtId) return
    const { data } = await api.get(`/geography/districts/${districtId}/kebeles`)
    kebeles.value = data
  }

  return { regions, zones, districts, kebeles, loadRegions, loadZones, loadDistricts, loadKebeles }
}
