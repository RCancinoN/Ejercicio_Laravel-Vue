import { ref, computed } from 'vue';
import { defineStore } from 'pinia';
import api from '@/services/api.js';

export const useCarStore = defineStore('car', () => {
  
    const shipping = ref<number>(0)
    const tax_total = ref<number>(0);
    const products_subtotal= ref<number>(0);
    const total = ref<number>(0);
    const client_id = ref<number>(0);
    const address_id = ref<number>(0);

    interface order{
        shipping: number
        tax_total: number
        products_subtotal: number
        total: number
        client_id: number
        address_id: number
        products: Product[]
    }

    const order = ref({
        client_id: 0,
        address_id: 0,
        shipping: 0,
        tax_total: 0,
        products_subtotal: 0,
        total: 0,
        products: [] as Product[]
    })

    interface Product {
        id: number
        name: string
        price: number
        image: string
        quantity: number
        tax: number
        subtotal: number
        tax_total: number
        tax_id: number
        total: number
    }


    //#region Products
    const products = ref<Product[]>([]);
    function addProduct(id: number, name: string, price: number, image: string, quantity: number, tax: number, tax_id: number, subtotal: number, tax_total: number, total: number){
        const existingProduct = products.value.find(product => product.id === id);
        if (existingProduct) {
            existingProduct.quantity += quantity;
            existingProduct.subtotal = Number((existingProduct.price * existingProduct.quantity).toFixed(2))
            existingProduct.tax_total = Number((existingProduct.tax * existingProduct.subtotal).toFixed(2))
            existingProduct.total = Number((existingProduct.subtotal + existingProduct.tax_total).toFixed(2))
        } 
        else {      
        products.value.push({
            id,
            name,
            price,
            image,
            quantity,
            tax,
            subtotal,
            tax_total,
            tax_id,
            total
        });
        }
        order.value.products = products.value;
    }

    function reduceProduct(id:number){
        const productToReduce = products.value.find(product => product.id === id);

        if (!productToReduce) return

        if(productToReduce.quantity > 1){
            productToReduce.quantity -= productToReduce.quantity;            
        }
        else{
            removeProduct(productToReduce.id);
        }
        order.value.products = products.value;
    }

    function removeProduct(id: number) {
        products.value = products.value.filter(
            product => product.id !== id
        )
    }
    //#endregion


    const getShipping = async () => {
        const res = await api.get('/shipping')
        shipping.value = Number(res.data)
    }

    const createOrder = async () => {
        const res = await api.post('/order',order.value)
        const response = res.data.data
    }


    const resetCar = () => {
        products.value = []

        shipping.value = 0
        tax_total.value = 0
        products_subtotal.value = 0
        total.value = 0
        client_id.value = 0
        address_id.value = 0

        order.value = {
            client_id: 0,
            address_id: 0,
            shipping: 0,
            tax_total: 0,
            products_subtotal: 0,
            total: 0,
            products: []
        }
    }


    return {products, addProduct, reduceProduct, removeProduct, getShipping, shipping, tax_total, products_subtotal, total, client_id, address_id, order, createOrder, resetCar};
});
