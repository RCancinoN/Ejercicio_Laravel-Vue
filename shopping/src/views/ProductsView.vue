<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import ProductElement from '@/components/ProductElement.vue';
import api from '@/services/api.js';


const products = ref([]);

const getProducts = async () => {
  try {
    const response = await api.get('/productos');
    products.value = response.data.data;
    console.log(response.data.data);
    
  } catch (err) {
    console.error(err);
  } 
};

onMounted(() => {
  getProducts();
});

</script>

<template>
  <div class="container products-view">
    <div class="row g-4 mt-3">
      <div
        class="col-12 col-sm-6 col-md-4 col-lg-3"
        v-for="product in products"
        :key="product.id"
      >
        <ProductElement :product="product" />
      </div>

      
    </div>
  </div>
</template>

<style scoped>
.products-view {
  position: sticky;
  margin-top: 90px;
  width:100%;
  color:black;
}

</style>
