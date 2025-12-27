import { defineStore } from 'pinia'
import axios from 'axios'

export interface Address {
  id: number
  line_1: string
  line_2: string
  city: string
  state: string
  zip: string
  client_id: number
}

export const useAddressStore = defineStore('address', {
  state: () => ({
    addresses: [] as Address[],
    selectedAddressId: null as number | null
  }),

  actions: {
    async fetchByClient(clientId: number) {
      const res = await axios.get(`/clientes/${clientId}/direcciones`)
      this.addresses = res.data.data
      this.selectedAddressId = null
    }
  }
})
