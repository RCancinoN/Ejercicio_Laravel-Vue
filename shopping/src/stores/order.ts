import { ref, computed } from 'vue';
import { defineStore } from 'pinia';
import api from '@/services/api.js';

export const useOrderStore = defineStore('order', () => {
  
    const orders = ref([]);
    const orderProducts = ref([]);
    
    const getOrders= async () => {
        const res = await api.get('/order')
        orders.value = res.data.data
    }

    const getOrderProducts = async (order_id : number) => {
        const res = await api.get('/orderProducts/' + order_id)
        orderProducts.value = res.data.data
    }

    return {getOrders, orders, getOrderProducts, orderProducts};
});