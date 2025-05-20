class AiICD10 {
  constructor(selector = '.ai-icd10') {
    this.selector = selector;
    this.init();
  }

  init() {
    const elements = document.querySelectorAll(this.selector);
    elements.forEach(el => {
      el.addEventListener('focus', () => this.createPopup(el));
    });
  }

  createPopup(targetElement) {
    // Cegah popup ganda
    this.removeExistingPopup();

    const popup = document.createElement('div');
    popup.className = 'ai-popup';
    popup.innerHTML = `
      <div class="ai-popup-inner">
        <button class="ai-generate-btn">🔮 Rekomendasi AI</button>
      </div>
    `;
    document.body.appendChild(popup);

    // Posisi popup
    const rect = targetElement.getBoundingClientRect();
    popup.style.position = 'absolute';
    popup.style.top = `${rect.bottom + window.scrollY + 5}px`;
    popup.style.left = `${rect.left + window.scrollX}px`;

    popup.querySelector('.ai-generate-btn').addEventListener('click', async () => {
      const response = await this.fetchRecommendation(targetElement.value);
      targetElement.value += "\n" + response; // Tambah teks rekomendasi
      this.removeExistingPopup();
    });
  }

  async fetchRecommendation(inputText) {
    try {
      const res = await fetch('/api/ai/recommend', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ input: inputText })
      });
      const data = await res.json();
      return data.recommendation;
    } catch (e) {
      console.error("AI Error:", e);
      return "Gagal mendapatkan rekomendasi.";
    }
  }

  removeExistingPopup() {
    const existing = document.querySelector('.ai-popup');
    if (existing) existing.remove();
  }
}

// Auto init
document.addEventListener('DOMContentLoaded', () => {
  new AiICD10(); // Aktif untuk semua elemen dengan .ai-icd10
});
