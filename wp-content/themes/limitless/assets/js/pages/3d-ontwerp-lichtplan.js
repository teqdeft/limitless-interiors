// 3D-ontwerp en lichtplan: before/after slider (3D-render left, photo of the finished room right).
// The range input sits over the whole image, so it works with mouse, touch and keyboard.
document.querySelectorAll('[data-compare]').forEach((box) => {
  const range = box.querySelector('input[type="range"]');
  if (!range) return;
  const update = () => box.style.setProperty('--pos', range.value + '%');
  range.addEventListener('input', update);
  update();
});
