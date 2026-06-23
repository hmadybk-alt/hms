document.addEventListener('DOMContentLoaded', () => {
    const branchSelect = document.querySelector('[data-doctor-branch]');
    const sectionSelect = document.querySelector('[data-doctor-section]');

    if (!branchSelect || !sectionSelect) {
        return;
    }

    const sections = Array.from(sectionSelect.querySelectorAll('option[data-branch-id]')).map((option) => ({
        branchId: option.dataset.branchId,
        label: option.textContent.trim(),
        value: option.value,
    }));

    const renderSections = (selectedSectionId = '') => {
        const placeholder = new Option('اختر القسم', '');
        sectionSelect.replaceChildren(placeholder);

        sections
            .filter((section) => section.branchId === branchSelect.value)
            .forEach((section) => {
                const option = new Option(section.label, section.value, false, section.value === selectedSectionId);
                option.dataset.branchId = section.branchId;
                sectionSelect.add(option);
            });

        sectionSelect.disabled = branchSelect.value === '';
    };

    renderSections(sectionSelect.dataset.selectedSection);

    branchSelect.addEventListener('change', () => renderSections());
});
