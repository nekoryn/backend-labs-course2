<template>
    <div
        v-if="article != null"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4"
        role="dialog"
        aria-modal="true"
        @click.self="close"
    >
        <div class="w-full max-w-md rounded-2xl bg-base-200 p-6 text-base-content shadow-2xl border border-base-content/10">
            <div class="flex items-start justify-between gap-4 mb-4">
                <h3 class="text-xl font-bold">Новая статья!</h3>
                <button
                    type="button"
                    class="text-base-content/60 hover:text-base-content text-xl leading-none"
                    aria-label="Закрыть"
                    @click="close"
                >
                    &times;
                </button>
            </div>

            <div class="alert alert-primary mb-6" role="alert">
                Добавлена новая статья
                <strong>
                    <a :href="`/articles/${article.id}`">{{ article.title }}</a>
                </strong>
            </div>

            <div class="flex justify-end gap-3">
                <button
                    type="button"
                    class="px-4 py-2 rounded-xl border border-base-content/10 bg-base-100 hover:bg-base-300 text-sm font-medium transition-colors"
                    @click="close"
                >
                    Закрыть
                </button>
                <a
                    :href="`/articles/${article.id}`"
                    class="px-4 py-2 rounded-xl bg-primary text-primary-content hover:bg-primary/90 text-sm font-medium transition-colors"
                >
                    Читать
                </a>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            article: null,
        };
    },
    methods: {
        close() {
            this.article = null;
        },
    },
    created() {
        window.Echo.channel('test').listen('NewArticleEvent', (article) => {
            console.log(article);
            this.article = article.article;
        });
    },
};
</script>
