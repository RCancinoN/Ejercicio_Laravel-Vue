import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '@/services/api.js';

export const useClientStore = defineStore('clients', () => {

  const clients = ref([]);
  const addresses = ref([]);
  const selectedClientId = ref<number | null>(null);
  const selectedAddressId = ref<number | null>(null);
  

  const getClients = async () => {
    const res = await api.get('/clientes')
    clients.value = res.data.data
  }

  const selectClient = async (client_id: number) => {
    selectedClientId.value = client_id
    await getAddresses(client_id)
  }

  const createClient = async (client: { first_name: string; last_name: string }) => {

  const res = await api.post('/clientes', client)

  const newClient = res.data.data

  clients.value.push(newClient)
  selectedClientId.value = newClient.id
  addresses.value = []
  selectedAddressId.value = null

  return newClient
}


  const getAddresses = async (client_id: number) => {
    const res = await api.get(`/direcciones/${client_id}`)
    addresses.value = res.data.data
    selectedAddressId.value = null
  }
  const selectAddress = (addressId: number) => {
    selectedAddressId.value = addressId
  }

  const createAddress = async (address: {
    line_1: string
    line_2: string
    city: string
    state: string
    zip: string
    }) => {
  if (!selectedClientId.value) return

  const res = await api.post(`/direcciones/${selectedClientId.value}/direcciones`, address)

  addresses.value.push(res.data.data)
  }

  const resetClientStore = () => {
    clients.value = []
    addresses.value = []
    selectedClientId.value = null
    selectedAddressId.value = null
  }
  

  return {clients, addresses, selectedClientId, getClients, selectClient, selectAddress, createClient, createAddress, resetClientStore}
})
