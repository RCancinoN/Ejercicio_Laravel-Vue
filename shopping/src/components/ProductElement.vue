<script setup lang="ts">
import { ref, computed } from 'vue';
import { useCarStore } from '@/stores/car';
import ProductsView from '@/views/ProductsView.vue';
const props = defineProps<{
  product: {
    id: number
    name: string
    price: number
    image: string,
    tax: number,
    tax_id: number,
    subtotal: number,
    tax_total : number,
    total : number
  }
}>()

const quantity = ref<number>(1);

const increase = () => {
  quantity.value++;
}

const decrease = () => {
  if (quantity.value > 1) {
    quantity.value--;
  }
}

const subtotal = computed(() => 
  Number((props.product.price * quantity.value).toFixed(2))
) 
const tax_total = computed(() => 
  Number((subtotal.value * props.product.tax).toFixed(2))
) 

const total = computed(() =>
  Number((subtotal.value + tax_total.value).toFixed(2))
)

const addToCar = () => {
  const carStore = useCarStore().addProduct(props.product.id, props.product.name, props.product.price, props.product.image, 
  quantity.value, props.product.tax, props.product.tax_id, subtotal.value, tax_total.value, total.value);
  quantity.value = 1;
  
}
</script>

<template>
  <div class="card h-100">
    <img :src="'../src/assets/images/'+ product.image +'.jpg'" class="card-img-top" />

    <div class="card-body d-flex flex-column">
      <h5 class="card-title">{{ product.name }}</h5>
      <p class="card-text fw-bold">$ {{ product.price }}</p>

      <div class="input-group mb-3">
        <button
          class="btn btn-outline-secondary"
          type="button"
          @click="decrease"
        >
          −
        </button>

        <input
          type="number"
          class="form-control text-center"
          v-model.number="quantity"
          min="1"
          step="1"
          @input="quantity < 1 && (quantity = 1)"
        />

        <button
          class="btn btn-outline-secondary"
          type="button"
          @click="increase"
        >
          +
        </button>
      </div>

      <button class="btn btn-primary mt-auto" @click="addToCar">
        Añadir ({{ quantity }})
      </button>
    </div>
  </div>
</template>

<style>
.card-img-top {
  object-fit: contain;
  height: 160px;
  padding: 10px;
}
</style>
