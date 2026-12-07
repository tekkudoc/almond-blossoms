<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    LayoutGrid,
    PenTool,
    CalendarHeart,
    Users,
    Settings2,
    Globe,
} from 'lucide-vue-next';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

import LogoMonogram from '@/components/LogoMonogram.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import NavFooter from '@/components/NavFooter.vue';

import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    { title: 'Overview', href: dashboard(), icon: LayoutGrid },
    { title: 'The Journal', href: '/admin/posts', icon: PenTool },
    { title: 'Celebrations', href: '/admin/celebrations', icon: CalendarHeart },
    { title: 'Inquiries', href: '/admin/inquiries', icon: Users },
];

const footerNavItems: NavItem[] = [
    { title: 'View Live Site', href: '/', icon: Globe },
    { title: 'Settings', href: '/admin/settings', icon: Settings2 },
];
</script>

<template>
    <Sidebar
        collapsible="icon"
        variant="sidebar"
        class="border-r border-brand-rose/10 bg-brand-dark"
    >
        <SidebarHeader class="border-b border-brand-rose/10 py-6">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child class="transition-colors hover:bg-brand-wine/50">
                        <Link :href="dashboard()" class="flex items-center gap-3">
                            <div class="flex aspect-square size-8 items-center justify-center rounded-sm bg-brand-blush text-brand-subheading">
                                <LogoMonogram class="h-5 w-auto" />
                            </div>
                            <div class="grid flex-1 text-left text-sm leading-tight">
                                <span class="truncate font-serif text-lg font-semibold text-brand-blush">Almond-Blossoms</span>
                                <span class="truncate text-[0.6rem] tracking-widest text-brand-rose/70 uppercase">Management</span>
                            </div>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent class="px-2 py-4">
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter class="border-t border-brand-rose/10 pt-4 pb-4">
            <NavFooter :items="footerNavItems" />
            <div class="mt-4 px-2">
                <NavUser />
            </div>
        </SidebarFooter>
    </Sidebar>
</template>

<style>
/* Keep all your existing styles unchanged */
[data-sidebar='menu-button'] { color: var(--color-brand-rose) !important; transition: all 0.3s ease; }
[data-sidebar='menu-button'] svg { color: var(--color-brand-mauve) !important; transition: all 0.3s ease; }
[data-sidebar='menu-button']:hover,
[data-sidebar='menu-button'][data-active='true'] { background-color: var(--color-brand-wine) !important; color: var(--color-brand-blush) !important; }
[data-sidebar='menu-button']:hover svg,
[data-sidebar='menu-button'][data-active='true'] svg { color: var(--color-brand-rose) !important; }
:root { --sidebar-background: var(--color-brand-dark) !important; --sidebar-border: color-mix(in srgb, var(--color-brand-rose) 10%, transparent) !important; }
.sidebar-menu-button { font-family: 'Montserrat', sans-serif; letter-spacing: 0.05em; }
</style>
