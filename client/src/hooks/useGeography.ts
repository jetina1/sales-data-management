import { useCallback, useState } from 'react'
import api from '@/api/client'

interface GeoItem {
  id: number
  name: string
}

export function useGeography() {
  const [regions, setRegions] = useState<GeoItem[]>([])
  const [zones, setZones] = useState<GeoItem[]>([])
  const [districts, setDistricts] = useState<GeoItem[]>([])
  const [kebeles, setKebeles] = useState<GeoItem[]>([])

  const loadRegions = useCallback(async () => {
    const { data } = await api.get('/geography/regions')
    setRegions(data.data ?? data)
  }, [])

  const loadZones = useCallback(async (regionId: number) => {
    if (!regionId) return setZones([])
    const { data } = await api.get(`/geography/regions/${regionId}/zones`)
    setZones(data.data ?? data)
  }, [])

  const loadDistricts = useCallback(async (zoneId: number) => {
    if (!zoneId) return setDistricts([])
    const { data } = await api.get(`/geography/zones/${zoneId}/districts`)
    setDistricts(data.data ?? data)
  }, [])

  const loadKebeles = useCallback(async (districtId: number) => {
    if (!districtId) return setKebeles([])
    const { data } = await api.get(`/geography/districts/${districtId}/kebeles`)
    setKebeles(data.data ?? data)
  }, [])

  return { regions, zones, districts, kebeles, loadRegions, loadZones, loadDistricts, loadKebeles }
}
