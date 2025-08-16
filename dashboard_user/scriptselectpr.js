document.addEventListener('DOMContentLoaded', () => {
  const selectCategorie = document.getElementById('groupeSelect1');
  const container = document.getElementById('formContainer1');

  
  let dataGlobal = null;

  // تحميل JSON من السيرفر (أو ملف محلي)
  fetch('caracteres_data.json')
    .then(response => response.json())
    .then(data => {
      dataGlobal = data;

      // ملء select 'categorie' بالقيم (مفاتيح JSON)
      for (const categorie in data) {
        const option = document.createElement('option');
        option.value = categorie;
        option.textContent = categorie;
        selectCategorie.appendChild(option);
      }
    })
    .catch(error => {
      console.error('Erreur lors du chargement du JSON:', error);
    });

  // عند تغير اختيار الفئة
  selectCategorie.addEventListener('change', () => {
    container.innerHTML = '';
    const selectedCategorie = selectCategorie.value;
    if (!selectedCategorie) return;

    const catData = dataGlobal[selectedCategorie];
    if (!catData) return;

    // === نوع الحرفة (type_artisan) radio buttons ===
    const typeArtisanSection = document.createElement('div');
    typeArtisanSection.innerHTML = `<h3>Type d'artisanat</h3>`;
    catData.type_artisan.forEach((type, idx) => {
      const idInput = `type_artisan_${idx}`;
      const label = document.createElement('label');
      label.htmlFor = idInput;
      label.style.display = 'block';
      label.style.marginBottom = '5px';

      const input = document.createElement('input');
      input.type = 'radio';
      input.name = 'type_artisan';
      input.value = type;
      input.id = idInput;
      if (idx === 0) input.checked = true;

      label.appendChild(input);
      label.appendChild(document.createTextNode(' ' + type));
      typeArtisanSection.appendChild(label);
    });
    container.appendChild(typeArtisanSection);

    // === الوظائف الأخرى كمجموعات checkboxes ===
    const checkboxFields = [
      { key: 'matiere_premiere', label: 'Matière première' },
      { key: 'techniques_de_fabrication', label: 'Techniques de fabrication' },
      { key: 'utilisation_finale', label: 'Utilisation finale' },
      { key: 'fonction_Motifs_et_styles', label: 'Fonction / Motifs et styles' },
      { key: 'finitions_fonction_decorative_ou_pratique', label: 'Finitions (décorative ou pratique)' },
    ];

    checkboxFields.forEach(field => {
      if (catData[field.key] && Array.isArray(catData[field.key])) {
        const section = document.createElement('div');
        section.innerHTML = `<h4>${field.label}</h4>`;

        catData[field.key].forEach((val, idx) => {
          const idCheckbox = `${field.key}_${idx}`;

          const label = document.createElement('label');
          label.htmlFor = idCheckbox;
          label.style.display = 'block';
          label.style.marginBottom = '4px';

          const checkbox = document.createElement('input');
          checkbox.type = 'checkbox';
          checkbox.name = `${field.key}[]`; // هام جدًا => [] لأنها مصفوفة
          checkbox.value = val;
          checkbox.id = idCheckbox;

          label.appendChild(checkbox);
          label.appendChild(document.createTextNode(' ' + val));

          section.appendChild(label);
        });

        container.appendChild(section);
      }
    });
  });
});

