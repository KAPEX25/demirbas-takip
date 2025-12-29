<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { computed } from 'vue'
import { usePage, Head, router, useForm, } from '@inertiajs/vue3'
const page = usePage()

const pageErrors = computed(() => (page.props.errors ?? {}) as Record<string, string>)

defineProps<{
  categories: { id: number; name: string }[]
}>()

const form = useForm({
  name: '',
})

const submit = () => {
  form.post('/categories', {
    onSuccess: () => form.reset('name'),
  })
}

const destroyCategory = (id: number) => {
  if (!confirm('Kategoriyi silmek istediğine emin misin?')) return
  router.delete(`/categories/${id}`)
}
</script>

<template>
  <Head title="Kategoriler" />

  <AppLayout :breadcrumbs="[{ title: 'Kategoriler', href: '/categories' }]">
    <div class="flex flex-col gap-4 rounded-xl p-4">
      <!-- Add card -->
      <div
        v-if="pageErrors.category"
        class="rounded-md border border-rose-500/30 bg-rose-500/10 px-4 py-2 text-sm text-rose-600 dark:text-rose-400"
      >
        {{ pageErrors.category }}
      </div>

      <div class="rounded-xl border border-border bg-card p-4 text-foreground">
        <form @submit.prevent="submit" class="flex gap-3">
          <div class="flex-1">
            <input
              v-model="form.name"
              type="text"
              placeholder="Örn: Bilgisayar, Mobilya..."
              class="w-full rounded-md border border-border bg-background px-3 py-2 text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring"
            />
            <div v-if="form.errors.name" class="mt-1 text-sm text-destructive">
              {{ form.errors.name }}
            </div>
          </div>

          <button
            type="submit"
            :disabled="form.processing"
            class="rounded-md bg-primary px-4 py-2 text-primary-foreground hover:bg-primary/90 disabled:opacity-50"
          >
            Ekle
          </button>
        </form>
      </div>

      <!-- List card -->
      <div class="overflow-hidden rounded-xl border border-border bg-card text-foreground">
        <table class="w-full text-left">
          <thead class="bg-muted/40 text-sm text-muted-foreground">
            <tr>
              <th class="px-4 py-3">Kategori</th>
              <th class="px-4 py-3 w-32 text-right">İşlem</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="!categories.length">
              <td colspan="2" class="px-4 py-6 text-center text-muted-foreground">
                Henüz kategori yok.
              </td>
            </tr>

            <tr v-for="c in categories" :key="c.id" class="border-t border-border">
              <td class="px-4 py-3">{{ c.name }}</td>
              <td class="px-4 py-3 text-right">
                <button
                  @click="destroyCategory(c.id)"
                  class="rounded-md bg-destructive px-3 py-1.5 text-destructive-foreground hover:bg-destructive/90"
                >
                  Sil
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>
