import { mount } from '@vue/test-utils';
import Today from '../pages/Today/Index.vue';

describe('Today workspace', () => {
  it('renders truthful empty states and handoffs', async () => {
    const wrapper = mount(Today, {
      global: {
        mocks: {
          $page: {
            props: {
              auth: { owner: null }
            }
          }
        }
      }
    });

    expect(wrapper.text()).toContain('اليوم');
    expect(wrapper.text()).toContain('لا توجد مهام بانتظارك حاليًا');

    const workspaceLinks = wrapper.findAll('[data-today-workspace]');
    expect(workspaceLinks).toHaveLength(4);
    expect(workspaceLinks.map((link) => link.attributes('href'))).toEqual([
      '/knowledge',
      '/simulation',
      '/progress',
      '/system',
    ]);

    expect(wrapper.find('[data-cep-region="right"]').exists()).toBe(false);
    expect(wrapper.find('[data-cep-region="bottom"]').exists()).toBe(false);

    expect(wrapper.text()).not.toContain('VS-001');
    expect(wrapper.text()).not.toContain('VS-002');
    expect(wrapper.text()).not.toContain('VS-003');
  });
});
