<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    nama: props.product.nama ?? "",
    deskripsi: props.product.deskripsi ?? "",
    category_id: props.product.category_id ?? "",
    harga: props.product.harga ?? "",
    stok: props.product.stok ?? 0,
});

const submit = () => {
    form.put(route("products.update", props.product.id), {
        forceFormData: true,
    });
};

const deleteProduct = (productId) => {
    if (!window.confirm("Yakin ingin menghapus produk ini?")) {
        return;
    }

    useForm({}).delete(route("products.destroy", productId));
};
</script>

<template>
    <Head title="Edit Produk" />

    <div class="min-h-screen bg-slate-50">
        <header class="border-b border-slate-200 bg-white">
            <div
                class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8"
            >
                <div>
                    <p class="text-sm text-slate-500">Sistem CRUD Produk</p>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Edit Produk
                    </h1>
                </div>
                <Link
                    :href="route('dashboard')"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                >
                    Kembali ke Dashboard
                </Link>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <section
                class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200"
            >
                <form
                    class="grid gap-4 md:grid-cols-2"
                    @submit.prevent="submit"
                >
                    <div>
                        <label class="text-sm text-slate-600">Nama</label>
                        <input
                            v-model="form.nama"
                            type="text"
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        />
                        <p
                            v-if="form.errors.nama"
                            class="mt-1 text-xs text-rose-600"
                        >
                            {{ form.errors.nama }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Kategori</label>
                        <select
                            v-model="form.category_id"
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Pilih kategori</option>
                            <option
                                v-for="category in categories"
                                :key="category.id"
                                :value="category.id"
                            >
                                {{ category.name }}
                            </option>
                        </select>
                        <p
                            v-if="form.errors.category_id"
                            class="mt-1 text-xs text-rose-600"
                        >
                            {{ form.errors.category_id }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Harga</label>
                        <input
                            v-model="form.harga"
                            type="number"
                            min="0"
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        />
                        <p
                            v-if="form.errors.harga"
                            class="mt-1 text-xs text-rose-600"
                        >
                            {{ form.errors.harga }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Stok</label>
                        <input
                            v-model="form.stok"
                            type="number"
                            min="0"
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        />
                        <p
                            v-if="form.errors.stok"
                            class="mt-1 text-xs text-rose-600"
                        >
                            {{ form.errors.stok }}
                        </p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm text-slate-600">Deskripsi</label>
                        <textarea
                            v-model="form.deskripsi"
                            rows="3"
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        ></textarea>
                        <p
                            v-if="form.errors.deskripsi"
                            class="mt-1 text-xs text-rose-600"
                        >
                            {{ form.errors.deskripsi }}
                        </p>
                    </div>
                    <div class="flex items-between gap-2 md:col-span-2">
                        <button
                            type="submit"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 disabled:opacity-60"
                            :disabled="form.processing"
                        >
                            Update Produk
                        </button>
                        <button
                            type="button"
                            class="rounded-lg bg-rose-600 px-3 py-2 text-sm font-medium text-white hover:bg-rose-500"
                            @click="deleteProduct(product.id)"
                        >
                            Hapus
                        </button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</template>
