<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">
// アコーディオン初期化関数
function initAccordion() {
  const allItems = document.querySelectorAll('.accordion-item');

  // 初期状態の設定
  allItems.forEach(item => {
    const content = item.querySelector('.accordion-content');
    content.style.display = item.classList.contains('active') ? 'block' : 'none';
  });

  // アコーディオンのクリック開閉処理
  document.querySelectorAll('.accordion-header').forEach(header => {
    header.addEventListener('click', () => {
      const item = header.parentElement;
      const isActive = item.classList.contains('active');

      allItems.forEach(i => {
        i.classList.remove('active');
        i.querySelector('.accordion-content').style.display = 'none';
      });

      if (!isActive) {
        item.classList.add('active');
        item.querySelector('.accordion-content').style.display = 'block';
      }
    });
  });

  // ハッシュでアコーディオンを開く関数
  function openAccordionByHash() {
    const hash = window.location.hash;
    if (hash && document.querySelector(hash)) {
      const target = document.querySelector(hash);

      allItems.forEach(i => {
        i.classList.remove('active');
        i.querySelector('.accordion-content').style.display = 'none';
      });

      target.classList.add('active');
      const content = target.querySelector('.accordion-content');
      if (content) content.style.display = 'block';

      setTimeout(() => {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 300);
    }
  }

  // 初期読み込み時にハッシュで開く
  openAccordionByHash();

  // ハッシュ変更時にも対応
  window.addEventListener('hashchange', openAccordionByHash);
}

// 任意のIDでアコーディオンを開く関数（外部リンク用）
window.openAccordionById = function(id) {
  const target = document.getElementById(id);
  if (!target) return;

  const allItems = document.querySelectorAll('.accordion-item');

  allItems.forEach(i => {
    i.classList.remove('active');
    i.querySelector('.accordion-content').style.display = 'none';
  });

  target.classList.add('active');
  const content = target.querySelector('.accordion-content');
  if (content) content.style.display = 'block';

  setTimeout(() => {
    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, 300);
}

// ページの完全読み込み後に初期化とクリックイベント設定
window.addEventListener('load', function () {
  initAccordion();

  // アコーディオンIDを順番で割り当て（A, B, C）
  const ids = ['step-a', 'step-b', 'step-c'];

  document.querySelectorAll('.accordion-option').forEach((box, index) => {
    const targetId = ids[index]; // index 0→step-a, 1→step-b…
    if (!targetId) return;

    box.addEventListener('click', function () {
      window.openAccordionById(targetId);
      history.replaceState(null, null, `#${targetId}`);
    });
  });
});</script>
<!-- end Simple Custom CSS and JS -->
