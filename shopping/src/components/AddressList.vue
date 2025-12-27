<script setup lang="ts">
import { ref } from 'vue'
import { useClientStore } from '@/stores/client'
import { storeToRefs } from 'pinia';
import { useCarStore } from '@/stores/car';

const clientStore = useClientStore()
const carStore = useCarStore();
const {order} = storeToRefs(carStore);
const form = ref({
  line_1: '',
  line_2: '',
  city: '',
  state: '',
  zip: ''
})

const submit = async () => {
  await clientStore.createAddress(form.value)

  form.value = {
    line_1: '',
    line_2: '',
    city: '',
    state: '',
    zip: ''
  }
}

const onSelect = (addressId: number) => {
  clientStore.selectAddress(addressId)
}
</script>


<template>
  <div v-if="clientStore.selectedClientId > 0">

    <h4 class="mb-3">Direcciones</h4>

    <div v-if="clientStore.addresses.length === 0" class="text-muted mb-3">
      Este cliente no tiene direcciones
    </div>

    <div v-else class="address-list">
      <label
        v-for="address in clientStore.addresses"
        :key="address.id"
        class="card address-item p-3"
        :class="{ 'border-primary': order.address_id === address.id }"
      >
        <div class="d-flex gap-3 align-items-start">
          <input
            type="radio"
            class="form-check-input mt-1"
            name="address"
            :value="address.id"
            v-model="order.address_id"
            :checked="clientStore.selectedAddressId === address.id"
            @change="onSelect(address.id)"
          />

          <div>
            <div class="fw-semibold">
              {{ address.line_1 }}
            </div>
            <div class="text-muted small">
              {{ address.line_2 }}
            </div>
            <div class="small">
              {{ address.city }}, {{ address.state }} — {{ address.zip }}
            </div>
          </div>
        </div>
      </label>
    </div>

    <hr class="my-4" />

    <h5 class="mb-3">Agregar dirección</h5>

    <div class="row g-3">
      <div class="col-12">
        <input
          v-model="form.line_1"
          class="form-control"
          placeholder="Línea 1"
        />
      </div>

      <div class="col-12">
        <input
          v-model="form.line_2"
          class="form-control"
          placeholder="Línea 2"
        />
      </div>

      <div class="col-md-6">
        <input
          v-model="form.city"
          class="form-control"
          placeholder="Ciudad"
        />
      </div>

      <div class="col-md-4">
        <input
          v-model="form.state"
          class="form-control"
          placeholder="Estado"
        />
      </div>

      <div class="col-md-2">
        <input
          v-model="form.zip"
          class="form-control"
          placeholder="CP"
        />
      </div>

      <div class="col-12">
        <button class="btn btn-success w-100" @click="submit">
          Crear dirección
        </button>
      </div>
    </div>

  </div>
</template>



<style scoped>
.address-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.address-item {
  display: flex;
  gap: 8px;
  cursor: pointer;
}

.address-card {
  cursor: pointer;
  transition: border-color 0.2s, box-shadow 0.2s;
}

.address-card:hover {
  box-shadow: 0 0 0 2px rgba(13,110,253,.25);
}

</style>

