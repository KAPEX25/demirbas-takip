<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import { reactive } from 'vue'

type Category = { id: number; name: string }
type User = { id: number; name: string }
type Item = {
  id: number
  name: string
  status: 'available' | 'assigned' | 'broken' | string
  category: { id: number; name: string }
  assignee: { id: number; name: string } | null
}

const props = defineProps<{
  items: Item[]
  categories: Category[]
  users: User[]
}>()

// Her item için seçilen kullanıcıyı tutar: assignTo[itemId] = userId
const assignTo = reactive<Record<number, number | null>>({})

const assignItem = (itemId: number) => {
  const userId = assignTo[itemId]
  if (!userId) return alert('Kullanıcı seçin')

  router.post(
    `/items/${itemId}/assign`,
    { user_id: userId },
    {
      preserveScroll: true,
      onSuccess: () => (assignTo[itemId] = null),
    },
  )
}

const unassignItem = (itemId: number) => {
  if (!confirm('Zimmeti kaldırıp eşyayı teslim almak istiyor musun?')) return
  router.delete(`/items/${itemId}/assign`, { preserveScroll: true })
}

const form = useForm({
  name: '',
  category_id: props.categories?.[0]?.id ?? null,
})

const submit = () => {
  form.post('/items', {
    preserveScroll: true,
    onSuccess: () => form.reset('name'),
  })
}

const destroyItem = (id: number) => {
  if (!confirm('Eşyayı silmek istediğine emin misin?')) return
  router.delete(`/items/${id}`, { preserveScroll: true })
}

const statusLabel = (s: string) => {
  if (s === 'available') return 'Müsait'
  if (s === 'assigned') return 'Zimmetli'
  if (s === 'broken') return 'Arızalı'
  return s
}

const updateStatus = (itemId: number, status: string) => {
  router.patch(
    `/items/${itemId}/status`,
    { status },
    { preserveScroll: true }
  )
}

const statusClasses = (s: string) => {
  if (s === 'available')
    return 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 ring-emerald-500/25'
  if (s === 'assigned')
    return 'bg-amber-500/15 text-amber-600 dark:text-amber-400 ring-amber-500/25'
  if (s === 'broken')
    return 'bg-rose-500/15 text-rose-600 dark:text-rose-400 ring-rose-500/25'
  return 'bg-muted text-foreground ring-border'
}
</script>

<template>
  <Head title="Eşyalar" />

  <AppLayout :breadcrumbs="[{ title: 'Eşyalar', href: '/items' }]">
    <div class="flex flex-col gap-4 rounded-xl p-4">
      <!-- Add Item -->
      <div class="rounded-xl border bg-card p-4">
        <div class="mb-3">
          <h2 class="text-base font-semibold text-foreground">Yeni Eşya Ekle</h2>
          <p class="text-sm text-muted-foreground">
            Eşya adı gir, kategori seç, ekle.
          </p>
        </div>

        <form @submit.prevent="submit" class="grid gap-3 md:grid-cols-12">
          <div class="md:col-span-6">
            <label class="mb-1 block text-sm text-muted-foreground">Eşya Adı</label>
            <input
              v-model="form.name"
              type="text"
              placeholder="Örn: Dell Laptop, Ofis Sandalyesi..."
              class="w-full rounded-md border border-border bg-background px-3 py-2 text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring"
            />
            <div
              v-if="form.errors.name"
              class="mt-1 text-sm text-rose-600 dark:text-rose-400"
            >
              {{ form.errors.name }}
            </div>
          </div>

          <div class="md:col-span-4">
            <label class="mb-1 block text-sm text-muted-foreground">Kategori</label>
            <select
              v-model="form.category_id"
              class="w-full rounded-md border border-border bg-background px-3 py-2 text-foreground focus:outline-none focus:ring-2 focus:ring-ring"
            >
              <option v-if="!props.categories.length" :value="null" disabled>
                Önce kategori ekle
              </option>
              <option v-for="c in props.categories" :key="c.id" :value="c.id">
                {{ c.name }}
              </option>
            </select>

            <div
              v-if="form.errors.category_id"
              class="mt-1 text-sm text-rose-600 dark:text-rose-400"
            >
              {{ form.errors.category_id }}
            </div>
          </div>

          <div class="md:col-span-2 flex items-end">
            <button
              type="submit"
              :disabled="form.processing || !form.category_id"
              class="w-full rounded-md bg-primary px-4 py-2 text-primary-foreground hover:opacity-90 disabled:opacity-50"
            >
              Ekle
            </button>
          </div>
        </form>
      </div>

      <!-- List -->
      <div class="overflow-hidden rounded-xl border bg-card">
        <div class="flex items-center justify-between border-b px-4 py-3">
          <h3 class="text-sm font-semibold text-foreground">Eşya Listesi</h3>
          <span class="text-sm text-muted-foreground">{{ props.items.length }} kayıt</span>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm">
            <thead class="bg-muted/50 text-muted-foreground">
              <tr>
                <th class="px-4 py-3">Eşya</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Durum</th>
                <th class="px-4 py-3">Kimde</th>
                <th class="px-4 py-3 w-64">Zimmet</th>
                <th class="px-4 py-3 w-32 text-right">İşlem</th>
              </tr>
            </thead>

            <tbody>
              <tr v-if="!props.items.length">
                <td colspan="6" class="px-4 py-8 text-center text-muted-foreground">
                  Henüz eşya yok.
                </td>
              </tr>

              <tr
                v-for="i in props.items"
                :key="i.id"
                class="border-t hover:bg-muted/30"
              >
                <!-- Eşya -->
                <td class="px-4 py-3 text-foreground">
                  {{ i.name }}
                </td>

                <!-- Kategori -->
                <td class="px-4 py-3 text-muted-foreground">
                  {{ i.category?.name ?? '-' }}
                </td>

                <!-- Durum -->
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <span
                        class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium ring-1"
                        :class="statusClasses(i.status)"
                        >
                        {{ statusLabel(i.status) }}
                        </span>

                        <!-- assigned iken kilitle (teslim al demek için) -->
                        <select
                        :value="i.status"
                        @change="updateStatus(i.id, ($event.target as HTMLSelectElement).value)"
                        :disabled="i.status === 'assigned'"
                        class="rounded-md border border-border bg-background px-2 py-1.5 text-foreground disabled:opacity-50"
                        >
                        <option value="available">Müsait</option>
                        <option value="broken">Arızalı</option>
                        <option value="assigned" disabled>Zimmetli</option>
                        </select>
                    </div>
                </td>

                <!-- Kimde -->
                <td class="px-4 py-3 text-muted-foreground">
                  {{ i.assignee?.name ?? '-' }}
                </td>

                <!-- Zimmet -->
                <td class="px-4 py-3">
                  <div class="flex items-center gap-2">
                    <!-- müsaitse zimmetle -->
                    <template v-if="i.status === 'available'">
                      <select
                        v-model="assignTo[i.id]"
                        class="w-full max-w-[220px] rounded-md border border-border bg-background px-2 py-1.5 text-foreground"
                      >
                        <option :value="null" disabled>Seç...</option>
                        <option v-for="u in props.users" :key="u.id" :value="u.id">
                          {{ u.name }}
                        </option>
                      </select>

                      <button
                        @click="assignItem(i.id)"
                        class="rounded-md bg-amber-600 px-3 py-1.5 text-white hover:bg-amber-700"
                      >
                        Zimmetle
                      </button>
                    </template>

                    <!-- zimmetliyse teslim al -->
                    <template v-else-if="i.status === 'assigned'">
                      <button
                        @click="unassignItem(i.id)"
                        class="rounded-md bg-emerald-600 px-3 py-1.5 text-white hover:bg-emerald-700"
                      >
                        Teslim Al
                      </button>
                    </template>

                    <!-- diğer durum -->
                    <template v-else>
                      <span class="text-xs text-muted-foreground">-</span>
                    </template>
                  </div>
                </td>

                <!-- İşlem -->
                <td class="px-4 py-3 text-right">
                  <button
                    @click="destroyItem(i.id)"
                    class="rounded-md bg-rose-600 px-3 py-1.5 text-white hover:bg-rose-700"
                  >
                    Sil
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="text-xs text-muted-foreground px-1">
        Durumlar: <b>available</b> (müsait), <b>assigned</b> (zimmetli), <b>broken</b> (arızalı).
      </div>
    </div>
  </AppLayout>
</template>
