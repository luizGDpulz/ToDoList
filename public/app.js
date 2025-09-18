
// Notas - lógica localStorage
const notesList = document.getElementById('notesList');
const addNoteBtn = document.getElementById('addNoteBtn');
const noteFormSection = document.getElementById('noteFormSection');
const noteTitle = document.getElementById('noteTitle');
const noteContent = document.getElementById('noteContent');
const saveNoteBtn = document.getElementById('saveNoteBtn');
const cancelNoteBtn = document.getElementById('cancelNoteBtn');
const toast = document.getElementById('toast');

function showToast(msg, success = true) {
  toast.textContent = msg;
  toast.className = `mb-4 p-2 rounded text-white text-center ${success ? 'bg-green-600' : 'bg-red-600'}`;
  toast.style.display = 'block';
  setTimeout(() => { toast.style.display = 'none'; }, 2000);
}

function getNotes() {
  return JSON.parse(localStorage.getItem('notes') || '[]');
}

function saveNotes(notes) {
  localStorage.setItem('notes', JSON.stringify(notes));
}

function renderNotes() {
  const notes = getNotes();
  notesList.innerHTML = '';
  if (notes.length === 0) {
    notesList.innerHTML = '<li class="text-center text-gray-400">Nenhuma nota cadastrada.</li>';
    return;
  }
  notes.forEach((note, idx) => {
    const li = document.createElement('li');
    li.className = 'bg-gray-50 px-3 py-2 rounded shadow-sm';
    li.innerHTML = `<div class="font-semibold">${note.title}</div><div class="text-sm text-gray-600">${note.content}</div>`;
    notesList.appendChild(li);
  });
}

addNoteBtn.onclick = () => {
  noteFormSection.style.display = 'flex';
  addNoteBtn.style.display = 'none';
  noteTitle.value = '';
  noteContent.value = '';
};

cancelNoteBtn.onclick = () => {
  noteFormSection.style.display = 'none';
  addNoteBtn.style.display = 'block';
};

saveNoteBtn.onclick = () => {
  const title = noteTitle.value.trim();
  const content = noteContent.value.trim();
  if (!title) {
    showToast('Título da nota é obrigatório', false);
    return;
  }
  const notes = getNotes();
  notes.push({ title, content });
  saveNotes(notes);
  showToast('Nota salva!');
  renderNotes();
  noteFormSection.style.display = 'none';
  addNoteBtn.style.display = 'block';
};

window.onload = renderNotes;
