<script setup>
import { Head, Link, useForm, usePage } from "@inertiajs/vue3";
import { ref, computed } from "vue";

defineProps({
    products: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const searchQuery = ref("");
const currentPage = ref(1);
const itemsPerPage = 10;

const formatRupiah = (value) => {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(Number(value || 0));
};

const filteredProducts = computed(() => {
    return page.props.products.filter((product) => {
        const query = searchQuery.value.toLowerCase();
        const matchesSearch =
            product.nama.toLowerCase().includes(query) ||
            product.deskripsi?.toLowerCase().includes(query) ||
            product.category?.name.toLowerCase().includes(query);

        if (page.props.auth.user.role === "teknologi") {
            const allowedCategories = ["Elektronik", "Furniture", "Aksesoris"];
            return (
                matchesSearch &&
                allowedCategories.includes(product.category?.name)
            );
        }
        return matchesSearch;
    });
});

const totalPages = computed(() => {
    return Math.ceil(filteredProducts.value.length / itemsPerPage);
});

const paginatedProducts = computed(() => {
    const start = (currentPage.value - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    return filteredProducts.value.slice(start, end);
});

const deleteProduct = (productId) => {
    if (!window.confirm("Yakin ingin menghapus produk ini?")) {
        return;
    }

    useForm({}).delete(route("products.destroy", productId));
};

const handleSearch = () => {
    currentPage.value = 1;
};

const logout = () => {
    useForm({}).post(route("logout"));
};

const exportToExcel = () => {
    const data = filteredProducts.value.map((product, index) => ({
        No: index + 1,
        "Nama Produk": product.nama,
        Kategori: product.category?.name || "-",
        Harga: product.harga,
        Stok: product.stok,
        Status: product.stok > 0 ? "Aktif" : "Habis",
        Deskripsi: product.deskripsi || "-",
    }));

    // Create CSV content
    const headers = Object.keys(data[0]);
    const csvContent = [
        headers.join(","),
        ...data.map((row) =>
            headers
                .map((header) => {
                    const value = row[header];
                    return typeof value === "string" && value.includes(",")
                        ? `"${value.replace(/"/g, '""')}"`
                        : value;
                })
                .join(","),
        ),
    ].join("\n");

    // Download file
    const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
    const link = document.createElement("a");
    const url = URL.createObjectURL(blob);
    link.setAttribute("href", url);
    link.setAttribute("download", `produk-${new Date().getTime()}.csv`);
    link.style.visibility = "hidden";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
};
</script>

<template>
    <Head title="Dashboard Produk" />

    <div class="min-h-screen bg-slate-50">
        <header class="border-b border-slate-200 bg-white">
            <div
                class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8"
            >
                <div>
                    <p class="text-sm text-slate-500">Sistem CRUD Produk</p>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Dashboard Produk
                    </h1>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-slate-900">
                            {{ page.props.auth.user.name }}
                        </p>
                        <p
                            class="text-xs text-slate-500"
                            :class="
                                page.props.auth.user.role === 'admin'
                                    ? 'text-amber-600'
                                    : 'text-slate-500'
                            "
                        >
                            {{
                                page.props.auth.user.role === "admin"
                                    ? "Admin"
                                    : "Guest"
                            }}
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="logout"
                        class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                    >
                        Logout
                    </button>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <p
                v-if="page.props.flash?.success"
                class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
            >
                {{ page.props.flash.success }}
            </p>

            <p
                v-if="page.props.flash?.error"
                class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"
            >
                {{ page.props.flash.error }}
            </p>

            <section>
                <div
                    class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between"
                >
                    <h2 class="text-lg font-semibold text-slate-900">
                        Daftar Produk ({{ filteredProducts.length }})
                    </h2>
                    <div class="flex flex-col gap-2 md:flex-row">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari produk, kategori..."
                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            @input="handleSearch"
                        />
                        <Link
                            v-if="page.props.auth.user.role === 'admin'"
                            :href="route('products.create')"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-indigo-500"
                        >
                            + Tambah Produk
                        </Link>
                        <button
                            v-if="page.props.auth.user.role === 'admin'"
                            @click="exportToExcel"
                            class="rounded-lg bg-green-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-green-500"
                        >
                            Export CSV
                        </button>
                    </div>
                </div>

                <!-- Tabel -->
                <div
                    class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-200"
                >
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50">
                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold text-slate-700"
                                >
                                    No
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold text-slate-700"
                                >
                                    Nama Produk
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold text-slate-700"
                                >
                                    Kategori
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold text-slate-700"
                                >
                                    Harga
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold text-slate-700"
                                >
                                    Stok
                                </th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-semibold text-slate-700"
                                >
                                    Status
                                </th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-semibold text-slate-700"
                                >
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(product, index) in paginatedProducts"
                                :key="product.id"
                                class="border-b border-slate-200 hover:bg-slate-50"
                            >
                                <td class="px-6 py-3 text-sm text-slate-600">
                                    {{
                                        (currentPage - 1) * itemsPerPage +
                                        index +
                                        1
                                    }}
                                </td>
                                <td class="px-6 py-3 text-sm text-slate-900">
                                    <div>
                                        <p class="font-medium">
                                            {{ product.nama }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            {{
                                                product.deskripsi ||
                                                "Tanpa deskripsi"
                                            }}
                                        </p>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-sm text-slate-600">
                                    {{ product.category?.name || "-" }}
                                </td>
                                <td
                                    class="px-6 py-3 text-sm text-slate-900 font-medium"
                                >
                                    {{ formatRupiah(product.harga) }}
                                </td>
                                <td class="px-6 py-3 text-sm text-slate-600">
                                    {{ product.stok }}
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-medium"
                                        :class="
                                            product.stok > 0
                                                ? 'bg-emerald-100 text-emerald-700'
                                                : 'bg-rose-100 text-rose-700'
                                        "
                                    >
                                        {{
                                            product.stok > 0 ? "Aktif" : "Habis"
                                        }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-center">
                                    <div
                                        v-if="
                                            page.props.auth.user.role ===
                                            'admin'
                                        "
                                        class="flex justify-center gap-2"
                                    >
                                        <Link
                                            :href="
                                                route(
                                                    'products.edit',
                                                    product.id,
                                                )
                                            "
                                            class="rounded-lg border border-slate-300 px-3 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            type="button"
                                            class="rounded-lg bg-rose-600 px-3 py-1 text-xs font-medium text-white hover:bg-rose-500"
                                            @click="deleteProduct(product.id)"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                    <div v-else class="text-xs text-slate-500">
                                        Read-only
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="paginatedProducts.length === 0">
                                <td
                                    colspan="7"
                                    class="px-6 py-8 text-center text-sm text-slate-500"
                                >
                                    Tidak ada produk ditemukan
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6 flex items-center justify-between">
                    <p class="text-sm text-slate-600">
                        Halaman {{ currentPage }} dari
                        {{ totalPages || 1 }} (Total:
                        {{ filteredProducts.length }} produk)
                    </p>
                    <div class="flex gap-2">
                        <button
                            :disabled="currentPage === 1"
                            @click="currentPage--"
                            class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            ← Sebelumnya
                        </button>
                        <div class="flex items-center gap-1">
                            <button
                                v-for="page in totalPages"
                                :key="page"
                                :class="
                                    currentPage === page
                                        ? 'bg-indigo-600 text-white'
                                        : 'border border-slate-300 text-slate-700 hover:bg-slate-100'
                                "
                                @click="currentPage = page"
                                class="rounded-lg px-3 py-2 text-sm font-medium"
                            >
                                {{ page }}
                            </button>
                        </div>
                        <button
                            :disabled="
                                currentPage === totalPages || totalPages === 0
                            "
                            @click="currentPage++"
                            class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            Selanjutnya →
                        </button>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>
