const search = document.getElementById('search');
if (search) {
  search.addEventListener('input', () => {
    const q = search.value.toLowerCase();
    document.querySelectorAll('#dataTable tbody tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
}


document.querySelectorAll('.delete-form').forEach(f => {
  f.addEventListener('submit', e => {
    if (!confirm('Delete this student?')) e.preventDefault();
  });
});

const dob = document.getElementById('dob');
if (dob) dob.max = new Date().toISOString().split('T')[0];

document.querySelectorAll('input[name="phone"]').forEach(p => {
  p.addEventListener('input', () => { p.value = p.value.replace(/\D/g, ''); });
});