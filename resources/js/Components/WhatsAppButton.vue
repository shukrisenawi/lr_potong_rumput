<script setup>
import { router } from '@inertiajs/vue3';
import { MessageCircle } from 'lucide-vue-next';
const props = defineProps({phone:String, source:{type:String,default:'hero'}, service:String, label:{type:String,default:'WhatsApp Kami'}});
function open(){ if(props.phone) router.post('/whatsapp',{source:props.source,service:props.service},{preserveScroll:true}); }
</script>
<template><button class="btn chat" :disabled="!phone" @click="open"><MessageCircle :size="20"/> {{ phone ? label : 'WhatsApp belum tersedia' }}</button></template>
