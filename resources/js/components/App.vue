<template>
    <div v-if="article != null" class="alert alert-primary alert-dismissible fade show" role="alert">
        Добавлена новая статья:
        <strong>
            <a :href="`/article/${article.id}`">{{ article.name }}</a>
        </strong>
        <button type="button" class="btn-close" @click="article = null" aria-label="Close"></button>
    </div>
</template>

<script>
export default {
    data() {
        return {
            article: null,
        };
    },
    created() {
        window.Echo.channel('test').listen('NewArticleEvent', (data) => {
            console.log(data);
            this.article = data.article;
        });
    },
};
</script>
