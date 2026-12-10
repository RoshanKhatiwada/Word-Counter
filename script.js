"use strict";
const editor = document.getElementById("subject");
const get = (id) => document.getElementById(id);
const number = (n) => n.toLocaleString("en-AU");
const wordsPattern =
  /[\p{L}\p{N}][\p{L}\p{N}\p{M}]*(?:['’\-][\p{L}\p{N}][\p{L}\p{N}\p{M}]*)*/gu;
const sample =
  "Good writing begins with a clear idea. A word counter helps you understand the length and structure of your work, whether you are preparing an essay, drafting an email or polishing a story.\n\nKeep your message simple. Choose words that matter, and give every sentence a purpose. Small edits can make a big difference.";
function stats(text) {
  return {
    words: (text.match(wordsPattern) || []).length,
    characters: Array.from(text).length,
    nonspace: Array.from(text.replace(/\s/gu, "")).length,
    sentences: text
      .split(/[.!?。！？]+/u)
      .filter((p) => /[\p{L}\p{N}]/u.test(p)).length,
    paragraphs: text.split(/\n[\t ]*\n+/u).filter((p) => /\S/u.test(p)).length,
  };
}
function update(changed = false) {
  const s = stats(editor.value);
  for (const [key, value] of Object.entries(s))
    get(key).textContent = number(value);
  const seconds = Math.ceil((s.words * 60) / 200);
  get("reading").textContent =
    seconds < 60
      ? `${seconds} sec`
      : `${Math.floor(seconds / 60)}m ${seconds % 60}s`;
  get("length-note").textContent =
    `${number(s.characters)} / 100,000 characters`;
  const goal = Number(get("goal").value);
  get("progress").max = goal;
  get("progress").value = Math.min(goal, s.words);
  get("goal-note").textContent = `${number(s.words)} of ${number(goal)} words`;
  get("goal-percent").textContent = `${Math.round((s.words / goal) * 100)}%`;
  if (changed) {
    get("status").textContent = "Live counts in your browser";
    const note = get("server-note");
    if (note) note.hidden = true;
  }
}
editor.addEventListener("input", () => update(true));
get("goal").addEventListener("change", () => update());
get("sample").addEventListener("click", () => {
  if (
    editor.value.trim() &&
    !window.confirm("Replace the current text with a sample?")
  )
    return;
  editor.value = sample;
  update(true);
  editor.focus();
});
get("clear").addEventListener("click", () => {
  editor.value = "";
  update(true);
  editor.focus();
});
get("copy").addEventListener("click", async () => {
  if (!editor.value) {
    get("status").textContent = "Enter some text first";
    return;
  }
  try {
    await navigator.clipboard.writeText(editor.value);
    get("status").textContent = "Text copied to clipboard";
  } catch {
    editor.focus();
    editor.select();
    get("status").textContent = "Text selected — press Command or Ctrl + C";
  }
});
update();
