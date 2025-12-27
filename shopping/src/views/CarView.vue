<script setup lang="ts">
import {computed, onMounted} from 'vue'
import { useCarStore } from '@/stores/car'
import CarElement from '@/components/CarElement.vue'
import { useRouter } from 'vue-router'
import { storeToRefs } from 'pinia'
import { useRoute } from 'vue-router'
import { RouterLink } from 'vue-router'

const route = useRoute()
const carStore = useCarStore()
const {order} = storeToRefs(carStore);

onMounted(async () => {
  await carStore.getShipping()
  order.value.shipping = carStore.shipping
})

const tax_total = computed(() => {
  const total = carStore.products.reduce((acc, product) => {
    return acc + (product.price * product.tax * product.quantity) ;
  }, 0)
  order.value.tax_total = Number(total.toFixed(2));
  return Number(total.toFixed(2))
})

const subtotal = computed(() => {
  const total = carStore.products.reduce((acc, product) => {
    return acc + product.price * product.quantity
  }, 0)
  order.value.products_subtotal = Number(total.toFixed(2));
  return Number(total.toFixed(2))
})

const total = computed(() => {
  const total = Number((subtotal.value + tax_total.value + carStore.shipping).toFixed(2));
  order.value.total = total;
  return total;
})


const router = useRouter()
const canContinue = computed(() => carStore.products.length > 0)


</script>

<template>
  <div class="car-view car-container border-start ps-3 bg-light">
    <h5 class="mb-3">Carrito</h5>

    <div v-if="carStore.products.length === 0" class="text-muted">
      Carrito vacío
    </div>

    <div v-else class="d-flex flex-column gap-2 ">
      <CarElement
      v-model="order.products"
        v-for="product in carStore.products"
        :key="product.id"
        :product="product"
      />
      <h4>Subtotal: ${{subtotal.toFixed(2)}}</h4>
      <h4>Impuestos: ${{tax_total.toFixed(2)}}</h4>
      <h4>Envío: ${{ carStore.shipping }}</h4>
      <h4>Total: ${{total.toFixed(2)}}</h4>
    </div>

    <RouterLink to="checkout" >
      <button class="btn btn-primary" :disabled="!canContinue" v-if="route.name === 'home'">
        Siguiente
      </button>
    </RouterLink> 
    <RouterLink to="/">
      <button class="btn btn-primary" v-if="route.name === 'checkout'">
        Atras
      </button>
    </RouterLink>
      
  </div>
</template>

<style scoped>
.car-view {
  position: sticky;
  margin-top: 90px;
  width:100%;
  color:black;
}
.card {
  top: 80px; 
}
.car-container {
  width: 30%;
  min-width: 320px;
  max-width: 420px;

  margin-left: auto;
  margin-right: 2rem;

  background: #fff;
  border-radius: 12px;
  padding: 1.5rem;

  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

</style>
