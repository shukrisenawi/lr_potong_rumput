<script setup>
import {Link,router,usePage} from '@inertiajs/vue3';
import {LayoutDashboard,Leaf,Images,Video,MapPin,Star,Settings,ExternalLink,LogOut,Sprout,Menu,X} from 'lucide-vue-next';
import {ref} from 'vue';
const page=usePage(), open=ref(false);
const links=[['Dashboard','/admin',LayoutDashboard],['Perkhidmatan','/admin/services',Leaf],['Portfolio','/admin/portfolios',Images],['Video YouTube','/admin/videos',Video],['Kawasan servis','/admin/areas',MapPin],['Testimoni','/admin/testimonials',Star],['Tetapan','/admin/settings',Settings]];
defineProps({title:String});
</script>
<template>
<div class="admin-shell">
  <aside class="sidebar" :class="{opened:open}"><a class="brand" href="/admin"><Sprout/> Laman Rapi <small>Admin</small></a><nav><Link v-for="[label,url,Icon] in links" :key="url" :href="url" :class="{active:page.url.split('?')[0]===url}" @click="open=false"><component :is="Icon" :size="19"/> {{label}}</Link></nav><a href="/" target="_blank" rel="noopener" class="sidebar-bottom"><ExternalLink :size="18"/> Lihat website</a><button class="sidebar-bottom" @click="router.post('/admin/logout')"><LogOut :size="18"/> Log keluar</button></aside>
  <div class="admin-main"><header class="admin-top"><button @click="open=!open" class="menu-btn" aria-label="Menu admin"><X v-if="open"/><Menu v-else/></button><strong>{{title}}</strong><span>{{page.props.auth.user?.name}}</span></header><main class="admin-body"><div v-if="page.props.flash.success" class="alert success">{{page.props.flash.success}}</div><div v-if="page.props.flash.error" class="alert">{{page.props.flash.error}}</div><slot/></main></div>
</div>
</template>
