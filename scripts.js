document.addEventListener("DOMContentLoaded", () => {
  const newsSlider = document.getElementById('newsSlider');
  if (newsSlider) {
    setInterval(() => {
      const scrollTarget = newsSlider.scrollLeft + newsSlider.offsetWidth;
      if (scrollTarget >= newsSlider.scrollWidth) {
        newsSlider.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        newsSlider.scrollTo({ left: scrollTarget, behavior: 'smooth' });
      }
    }, 5200);
  }

  const diseaseSearch = document.getElementById('diseaseSearch');
  const diseaseCategory = document.getElementById('diseaseCategory');
  const diseaseCards = Array.from(document.querySelectorAll('.disease-card'));
  const diseaseDetail = document.getElementById('diseaseDetail');

  const diseaseGuide = {
    Hypertension: {
      category: 'Cardiology',
      info: 'High blood pressure that increases risk for heart disease and stroke.',
      prevention: 'Reduce salt, exercise regularly, and monitor blood pressure.',
      cure: 'Lifestyle changes and medications prescribed by a cardiologist.'
    },
    Osteoarthritis: {
      category: 'Orthopedics',
      info: 'Joint pain from cartilage wear causing stiffness and discomfort.',
      prevention: 'Keep joints active, maintain healthy weight, and avoid repetitive strain.',
      cure: 'Pain management, physical therapy, and in severe cases joint surgery.'
    },
    Asthma: {
      category: 'Pediatrics',
      info: 'A chronic airway condition causing wheezing and breathing difficulty.',
      prevention: 'Avoid triggers, use inhalers as directed, and follow an asthma plan.',
      cure: 'Control with inhalers, medication, and doctor-monitored treatment.'
    },
    Migraine: {
      category: 'Neurology',
      info: 'Intense headaches with light sensitivity and nausea.',
      prevention: 'Track triggers, manage stress, and maintain regular sleep.',
      cure: 'Medication, rest, hydration, and trigger avoidance.'
    }
  };

  function refreshDiseaseList() {
    const query = diseaseSearch?.value.trim().toLowerCase() || '';
    const category = diseaseCategory?.value || 'all';
    diseaseCards.forEach(card => {
      const name = card.dataset.name.toLowerCase();
      const cardCategory = card.dataset.category.toLowerCase();
      const matchesQuery = !query || name.includes(query);
      const matchesCategory = category === 'all' || cardCategory === category.toLowerCase();
      card.style.display = matchesQuery && matchesCategory ? 'block' : 'none';
    });
  }

  if (diseaseSearch) diseaseSearch.addEventListener('input', refreshDiseaseList);
  if (diseaseCategory) diseaseCategory.addEventListener('change', refreshDiseaseList);

  diseaseCards.forEach(card => {
    card.addEventListener('click', () => {
      const name = card.dataset.name;
      const detail = diseaseGuide[name];
      if (!detail || !diseaseDetail) return;
      diseaseDetail.innerHTML = `
        <h3>${name}</h3>
        <div class="doctor-meta"><span>${detail.category}</span></div>
        <h4>Disease Information</h4>
        <p>${detail.info}</p>
        <h4>Preventions</h4>
        <p>${detail.prevention}</p>
        <h4>Cures</h4>
        <p>${detail.cure}</p>
      `;
    });
  });

  const doctorSearch = document.getElementById('doctorSearch');
  const filterLocation = document.getElementById('filterLocation');
  const filterSpeciality = document.getElementById('filterSpeciality');
  const filterAvailability = document.getElementById('filterAvailability');
  const filterFees = document.getElementById('filterFees');
  const doctorCardsList = Array.from(document.querySelectorAll('.doctor-card'));
  const doctorFilterReset = document.getElementById('doctorFilterReset');

  const doctorEmptyState = document.getElementById('doctorEmptyState');
  const doctorEmptyTitle = document.getElementById('doctorEmptyTitle');
  const doctorEmptyMessage = document.getElementById('doctorEmptyMessage');
  const doctorCardsGrid = document.getElementById('doctorCards');

  function updateDoctorFilters() {
    const nameQuery = doctorSearch?.value.trim().toLowerCase() || '';
    const locationRaw = filterLocation?.value || 'all';
    const specialityRaw = filterSpeciality?.value || 'all';
    const locationValue = locationRaw.toLowerCase();
    const specialityValue = specialityRaw.toLowerCase();
    const availabilityValue = filterAvailability?.value.toLowerCase() || 'all';
    const feesValue = filterFees?.value.toLowerCase() || 'all';

    const escapeHtml = (value) => value.replace(/[&<>'"]/g, (char) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
    }[char]));

    let visibleCount = 0;
    doctorCardsList.forEach(card => {
      const cardName = card.querySelector('h3')?.textContent.toLowerCase() || '';
      const cardSpecialty = (card.dataset.specialty || '').toLowerCase();
      const cardCity = (card.dataset.city || '').toLowerCase();
      const cardAvailability = (card.dataset.availability || '').toLowerCase();
      const cardFees = Number(card.dataset.fees || 0);

      const matchesText = !nameQuery || cardName.includes(nameQuery) || cardSpecialty.includes(nameQuery);
      const matchesLocation = locationValue === 'all' || cardCity === locationValue;
      const matchesSpeciality = specialityValue === 'all' || cardSpecialty === specialityValue;
      const matchesAvailability = availabilityValue === 'all' || cardAvailability === availabilityValue;
      let matchesFees = true;
      if (feesValue === 'under 1500') matchesFees = cardFees < 1500;
      if (feesValue === '1500 - 3000') matchesFees = cardFees >= 1500 && cardFees <= 3000;
      if (feesValue === 'above 3000') matchesFees = cardFees > 3000;

      const show = matchesText && matchesLocation && matchesSpeciality && matchesAvailability && matchesFees;
      card.classList.toggle('is-hidden', !show);
      if (show) visibleCount++;
    });

    if (doctorEmptyState) {
      if (visibleCount === 0 && doctorCardsList.length > 0) {
        const cityLabel = locationRaw !== 'all' ? locationRaw : '';
        const specLabel = specialityRaw !== 'all' ? specialityRaw : '';
        let title = 'No doctors match your filters';
        let msg = 'Try another city, specialty, or doctor name.';
        if (cityLabel && specLabel) {
          title = `${escapeHtml(specLabel)} specialist is not available in ${escapeHtml(cityLabel)}`;
          msg = `No ${escapeHtml(specLabel)} doctor is listed for ${escapeHtml(cityLabel)} right now. Reset filters or try another option.`;
        } else if (specLabel) {
          title = `${escapeHtml(specLabel)} specialist is not available`;
          msg = `Currently no ${escapeHtml(specLabel)} doctor is listed. Try another specialty.`;
        } else if (cityLabel) {
          title = `No doctors available in ${escapeHtml(cityLabel)}`;
          msg = `No doctor is registered in ${escapeHtml(cityLabel)} yet. Try another city.`;
        } else if (nameQuery) {
          title = `No results for "${escapeHtml(nameQuery)}"`;
          msg = 'Try a different name or specialty keyword.';
        }
        doctorEmptyTitle.innerHTML = title;
        doctorEmptyMessage.innerHTML = msg;
        doctorEmptyState.style.display = 'flex';
        if (doctorCardsGrid) doctorCardsGrid.style.display = 'none';
      } else {
        doctorEmptyState.style.display = 'none';
        if (doctorCardsGrid) doctorCardsGrid.style.display = '';
      }
    }
  }

  [doctorSearch, filterLocation, filterSpeciality, filterAvailability, filterFees].forEach(el => {
    if (!el) return;
    el.addEventListener('input', updateDoctorFilters);
    el.addEventListener('change', updateDoctorFilters);
    el.addEventListener('keyup', updateDoctorFilters);
  });

  if (doctorFilterReset) {
    doctorFilterReset.addEventListener('click', (e) => {
      e.preventDefault();
      if (doctorSearch) doctorSearch.value = '';
      if (filterLocation) filterLocation.value = 'all';
      if (filterSpeciality) filterSpeciality.value = 'all';
      if (filterAvailability) filterAvailability.value = 'all';
      if (filterFees) filterFees.value = 'all';
      updateDoctorFilters();
    });
  }

  // Run once on load so empty-state is correctly hidden/shown.
  if (doctorCardsList.length > 0) updateDoctorFilters();

  const loginTabs = document.querySelectorAll('#loginTabs .tab');
  loginTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      loginTabs.forEach(item => item.classList.remove('active'));
      tab.classList.add('active');
    });
  });
});

/* ===== Profile photo preview ===== */
function carePreviewPhoto(input, previewSel) {
  if (!input.files || !input.files[0]) return;
  const r = new FileReader();
  r.onload = e => {
    const target = document.querySelector(previewSel);
    if (target) target.innerHTML = '<img src="' + e.target.result + '" alt="preview">';
  };
  r.readAsDataURL(input.files[0]);
}
