<script setup lang="ts">

import { useRouter } from 'vue-router'
import { useCarStore } from '@/stores/car'

const carStore = useCarStore();
const router = useRouter()

const createNewOrder = async () => {
    await carStore.createOrder();
    router.push({
    name: 'orders'
  })
}

</script>

<template>
    <div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <h3 class="mb-4">Pago con tarjeta</h3>

      <form @submit.prevent="createNewOrder">
        <div class="mb-3">
          <label class="form-label">Nombre del titular</label>
          <input
            type="text"
            class="form-control"
            placeholder="Nombre del titular"
          />
        </div>

        <div class="mb-3">
          <label class="form-label">Número de tarjeta</label>
          <input
            type="text"
            class="form-control"
            placeholder="4242 4242 4242 4242"
          />
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Fecha de expiración</label>
            <input
              type="text"
              class="form-control"
              placeholder="MM/AA"
            />
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">CVV</label>
            <input
              type="text"
              class="form-control"
              placeholder="123"
            />
          </div>
        </div>

        <button
          class="btn btn-primary w-100 mt-3"
        >
          Comprar
        </button>
      
      </form>

    </div>
  </div>
</div>

</template>