<script setup lang="ts">

import { ref, onMounted } from 'vue';
import ProductElement from '@/components/ProductElement.vue';
import ClientSelect from '@/components/ClientSelect.vue';
import AddressList from '@/components/AddressList.vue';
import PaymentComponent from '@/components/PaymentComponent.vue';
import api from '@/services/api.js';

</script>

<template>
  <div class="checkout-view">
    <div class="checkout-left">
      <ClientSelect />
      <AddressList />
    </div>

    <div class="checkout-right">
      <PaymentComponent />
    </div>
  </div>
</template>


<style scoped>

.checkout-view {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2rem;
  align-items: stretch;
  width: 100%;
  max-width: 1100px;

  margin-top: 90px;
}

.checkout-left {
  display: flex;
  flex-direction: column;
  gap: 2rem;
  margin-left: 15%;
}


.checkout-right {
  display: flex;
  align-items: flex-start;
}

.checkout-left,
.checkout-right {
  min-height: 100%;
}


</style>