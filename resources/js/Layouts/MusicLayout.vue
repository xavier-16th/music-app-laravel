<template>
    <div>
        <nav class="bg-gray-800">
            <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                <div class="flex min-h-16 flex-wrap items-center justify-between gap-2 py-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="flex flex-shrink-0 items-center">
                            <Link :href="route('home')">
                                <img class="h-8 w-auto" src="/images/spotify.png">
                            </Link>
                        </div>
                        <div class="sm:ml-6">
                            <div class="flex flex-wrap">
                                <Link
                                    :href="route('tracks.index')"
                                    class="rounded-md px-3 py-2 text-sm font-medium"
                                    :class="[route().current('tracks.*') || route().current('music.index') ? 'text-white' : 'text-gray-500']"
                                >Mes musiques</Link>
                                <Link
                                    v-if="$page.props.auth.user"
                                    :href="route('playlists.index')"
                                    class="rounded-md px-3 py-2 text-sm font-medium"
                                    :class="[route().current('playlists.*') ? 'text-white' : 'text-gray-500']"
                                >Mes playlists</Link>
                                <Link
                                    v-if="$page.props.auth.user"
                                    :href="route('api-keys.index')"
                                    class="rounded-md px-3 py-2 text-sm font-medium text-gray-500"
                                >Mes clés API</Link>
                            </div>
                        </div>
                    </div>
                    <Link
                        v-if="!$page.props.auth.user"
                        :href="route('login')"
                        class="text-sm text-gray-300"
                    >Connexion</Link>
                    <div v-else class="flex items-center gap-4 text-sm text-gray-300">
                        <Link :href="route('dashboard')">{{ $page.props.auth.user.name }}</Link>
                        <Link :href="route('logout')" method="post" as="button">Déconnexion</Link>
                    </div>
                </div>
            </div>
        </nav>

        <div class="px-16">
            <div class="flex justify-between items-center">
                <h4 class="text-3xl font-bold my-8">
                    <slot name="title" />
                </h4>
                <div>
                    <slot name="action" />
                </div>
            </div>
            <slot name="content" />
        </div>
    </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';

export default {
    name: 'MusicLayout',
    components: {
        Link,
    },
};
</script>
