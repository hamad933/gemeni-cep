<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

import { CEP_GLOBAL_DESTINATIONS } from '../../components/cep/navigation';
import CepEmptyState from '../../components/shared/CepEmptyState.vue';
import CepWorkspaceLayout from '../../layouts/CepWorkspaceLayout.vue';

const workspaceDescriptions = {
  today: '',
  knowledge: 'استكشف المراجع، اقرأ الدروس، وشاهد التصورات لتعزيز فهمك النظري.',
  simulation: 'قم بتشغيل السيناريوهات العملية واختبر مهاراتك في بيئة افتراضية آمنة.',
  progress: 'راجع الأدلة التي جمعتها، وتابع مستوى إتقانك للمهارات المختلفة.',
  system: 'إدارة عمليات النظام وحالة البيئة وعرض السجلات التقنية.',
} as const;

const workspaceReferences = CEP_GLOBAL_DESTINATIONS.filter(
  (destination) => destination.key !== 'today',
).map((destination) => ({
  ...destination,
  description: workspaceDescriptions[destination.key],
}));
</script>

<template>
  <Head title="اليوم" />

  <CepWorkspaceLayout active-destination="today">
    <template #left>
      <nav class="cep-structure-nav" aria-label="بنية سطح اليوم">
        <p class="cep-kicker">اليوم</p>
        <a
          class="cep-structure-nav__link cep-structure-nav__link--active focus-ring"
          href="#today-focus"
        >
          الآن
        </a>
        <a class="cep-structure-nav__link focus-ring" href="#workspace-handoffs"> مساحات العمل </a>
      </nav>
    </template>

    <section id="today-focus" aria-labelledby="today-title">
      <p class="cep-kicker">نظرة عامة</p>
      <h1 id="today-title" class="cep-page-title">مرحباً بك في المنصة</h1>
      <p class="cep-lede">
        نقطة الانطلاق لرحلتك في تعلم الأمن السيبراني. يمكنك من هنا متابعة آخر التحديثات والوصول السريع إلى مساحات العمل الخاصة بك.
      </p>
    </section>

    <section class="cep-section" aria-labelledby="attention-title">
      <p class="cep-kicker">المهام والمتابعة</p>
      <h2 id="attention-title" class="cep-section-title">ما يحتاج انتباهك الآن</h2>
      <CepEmptyState
        class="cep-section__body"
        title="لا توجد مهام بانتظارك حاليًا"
        description="ابدأ من المكتبة لاختيار موضوع للتعلّم أو انتقل إلى مساحات العمل لاستكشاف السيناريوهات المتاحة."
      />
    </section>

    <section id="workspace-handoffs" class="cep-section" aria-labelledby="workspace-handoffs-title">
      <p class="cep-kicker">الوصول السريع</p>
      <h2 id="workspace-handoffs-title" class="cep-section-title">مساحات العمل</h2>
      <p class="cep-context-copy today-workspace-intro">
        انتقل مباشرة إلى الأقسام الرئيسية في المنصة لمواصلة التعلم والتطبيق العملي ومتابعة تقدمك.
      </p>

      <div class="today-workspace-grid" aria-label="مساحات العمل الرئيسية">
        <Link
          v-for="workspace in workspaceReferences"
          :key="workspace.key"
          :href="workspace.href"
          class="today-workspace-card focus-ring"
          :data-today-workspace="workspace.key"
        >
          <span class="today-workspace-card__title">{{ workspace.label }}</span>
          <span class="today-workspace-card__description">{{ workspace.description }}</span>
          <span class="today-workspace-card__action">فتح مساحة العمل</span>
        </Link>
      </div>
    </section>
  </CepWorkspaceLayout>
</template>

<style scoped>
#today-focus,
#workspace-handoffs {
  scroll-margin-top: 8rem;
}

.today-workspace-intro {
  max-width: 54rem;
}

.today-workspace-grid {
  display: flex;
  flex-direction: column;
  gap: 0;
  margin-top: 1.5rem;
}

.today-workspace-card {
  display: flex;
  flex-direction: column;
  min-width: 0;
  gap: 0.5rem;
  border-bottom: 1px solid var(--cep-border);
  padding: 1.25rem 0.5rem;
  color: inherit;
  text-decoration: none;
  transition:
    background-color 140ms ease,
    padding-inline-start 140ms ease;
}

.today-workspace-card:last-child {
  border-bottom: none;
}

.today-workspace-card:hover {
  background-color: rgb(10 35 51 / 0.4);
  padding-inline-start: 1rem;
}

.today-workspace-card__title {
  color: var(--cep-text);
  font-size: 1.1rem;
  font-weight: 780;
}

.today-workspace-card__description {
  color: var(--cep-text-muted);
  font-size: 0.9rem;
  line-height: 1.75;
}

.today-workspace-card__action {
  color: #8ce8f7;
  font-size: 0.85rem;
  font-weight: 750;
  margin-top: 0.25rem;
}

@media (max-width: 48rem) {
  .today-workspace-card {
    padding: 1rem 0.25rem;
  }
}
</style>
