<script setup lang="ts">
import { useCarStore } from '@/stores/car';

const cardStore = useCarStore();

const props = defineProps<{
  product: {
    id: number
    name: string
    price: number
    image: string
    quantity: number
  }
}>()

const increase = () => {
  props.product.quantity++;
}

const decrease = () => {
  if (props.product.quantity > 1) {
    props.product.quantity--;
  }else{
    cardStore.removeProduct(props.product.id);
  }
}

const deleteProduct = () => {
    cardStore.removeProduct(props.product.id);
}
</script>

<template>
  <div class="card-body ">
  <div class="d-flex align-items-center gap-2 mb-2">
    <img
      :src="'../src/assets/images/' + product.image + '.jpg'"
      class="rounded"
      width="50"
      height="50"
    />

    <div class="flex-grow-1">
      <div class="fw-bold">{{ product.name }}</div>
      <small class="text-muted">
        {{ product.quantity }} × ${{ product.price }}
      </small>
    </div>

    <button class="btn btn-sm btn-danger" @click="deleteProduct">
      Borrar
    </button>
  </div>

  <div class="d-flex align-items-center justify-content-between gap-2">
    <div class="btn-group">
      <button class="btn btn-outline-secondary btn-sm" @click="decrease">−</button>
      <button class="btn btn-outline-secondary btn-sm" disabled>
        {{ product.quantity }}
      </button>
      <button class="btn btn-outline-secondary btn-sm" @click="increase">+</button>
    </div>

    <div class="fw-bold">
      ${{ product.price * product.quantity }}
    </div>
  </div>
</div>

</template>
