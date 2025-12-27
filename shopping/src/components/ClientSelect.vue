<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { useClientStore } from '@/stores/client'
import { useCarStore } from '@/stores/car'
import { storeToRefs } from 'pinia'

const clientStore = useClientStore()

const carStore = useCarStore();
const {order} = storeToRefs(carStore);

const selectedClient = ref<number | 'new' | ''>('')

const first_name = ref('')
const last_name = ref('')
const loading = ref(false)

onMounted(() => {
  clientStore.getClients()
})

watch(selectedClient, (value) => {
  if (typeof value === 'number') {
    clientStore.selectClient(value)
  }
})

const createClient = async () => {
  if (!first_name.value || !last_name.value) return

  loading.value = true

  try {
    const client = await clientStore.createClient({
      first_name: first_name.value,
      last_name: last_name.value
    })

    selectedClient.value = client.id
    first_name.value = ''
    last_name.value = ''
  } finally {
    loading.value = false
  }
}

const onChange = () => {
  if (order.value.client_id) {
    clientStore.selectClient(order.value.client_id)
  }
}
</script>

<template>
  <div class="container mt-5 pt-4">
    <div class="row g-4">
      <select v-model="order.client_id" class="form-select" @change="onChange">
        <option value="0">Crear nuevo cliente</option>

        <option
          v-for="client in clientStore.clients"
          :key="client.id"
          :value="client.id"
        >
          {{ client.first_name }} {{ client.last_name }}
        </option>
      </select>

      <form
        v-if="clientStore.selectedClientId == 0 || clientStore.selectedClientId == null"
        class="border rounded p-3"
        @submit.prevent="createClient"
      >
        <input
          v-model="first_name"
          class="form-control mb-2"
          placeholder="Nombre"
        />

        <input
          v-model="last_name"
          class="form-control mb-2"
          placeholder="Apellido"
        />

        <button class="btn btn-success w-100" :disabled="loading">
          Crear cliente
        </button>
      </form>
    </div>
  </div>
</template>


