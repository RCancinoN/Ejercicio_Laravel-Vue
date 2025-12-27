<script setup lang="ts">
import { onMounted } from 'vue'
import { useOrderStore } from '@/stores/order'
import { useClientStore } from '@/stores/client'
import { useCarStore } from '@/stores/car'

const orderStore = useOrderStore()

const carStore = useCarStore()
carStore.resetCar()

const clientStore = useClientStore()
clientStore.resetClientStore()


onMounted(async () => {
  await orderStore.getOrders()
})
</script>

<template>
  <div class="container mt-5 orderTable">
    <h3 class="mb-4">Órdenes</h3>

    <table class="table table-striped table-hover align-middle">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Cliente</th>
      <th>Dirección</th>
      <th>Subtotal</th>
      <th>Impuestos</th>
      <th>Envío</th>
      <th>Total</th>
      <th>Productos</th>
    </tr>
  </thead>

  <tbody>
    <tr v-if="orderStore.orders.length === 0">
      <td colspan="8" class="text-center text-muted">
        No hay órdenes registradas
      </td>
    </tr>

        <tr v-for="order in orderStore.orders" :key="order.id">
        <td>{{ order.id }}</td>
        <td>{{ order.client_id }}</td>
        <td>{{ order.address_id }}</td>
        <td>${{ order.products_subtotal }}</td>
        <td>${{ order.tax_total }}</td>
        <td>${{ order.shipping }}</td>
        <td class="fw-bold">${{ order.total }}</td>
        <td>
            <button
            class="btn btn-sm btn-outline-primary"
            @click="orderStore.getOrderProducts(order.id)"
            >
            Mostrar
        </button>
      </td>
    </tr>
  </tbody>
</table>

  </div>

  <div class="container mt-5">
    <div
  v-if="orderStore.orderProducts.length > 0"
  class="container mt-5"
>
  <h3 class="mb-4">Productos de la orden</h3>

  <table class="table table-striped table-hover align-middle">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Subtotal</th>
        <th>Impuestos</th>
        <th>Total</th>
      </tr>
    </thead>

    <tbody>
      <tr
        v-for="product in orderStore.orderProducts"
        :key="product.id"
      >
        <td>{{ product.id }}</td>
        <td>{{ product.product }}</td>
        <td>{{ product.quantity }}</td>
        <td>${{ product.price }}</td>
        <td>${{ product.subtotal }}</td>
        <td>${{ product.tax_total }}</td>
        <td class="fw-bold">${{ product.total }}</td>
      </tr>
    </tbody>
  </table>
</div>

  </div>
</template>

<style scoped>
.orderTable{
    padding-top: 50px; 
}
</style>
