# Translation Guidelines (`app/src/i18n`)

Read and follow these rules every time you add, edit, or remove anything in `app/src/i18n/languages/`.

---

## 1. Always update all 3 languages

The app supports 3 languages (`AVAILABLE_LANGUAGES` in `app/src/constants.php`), with French as the default:

- `languages/fr.php` (default)
- `languages/en.php`
- `languages/de.php`

Never add, rename, or delete a key in only one or two files. Every change must be translated naturally into all 3 languages in the same edit.

---

## 2. Identical structure and key order

All 3 files must share the **exact same structure and key order**, including:

- Top-level keys in the exact same order
- Nested array keys and indices in the exact same order (e.g., `days`, `months`, `categories`)
- Matching section comments and blank-line grouping

### Mandatory verification

After editing translation files, run this check from the repository root to verify key and order parity across `fr.php`, `en.php`, and `de.php`:

```bash
php -r '
$langs = ["fr", "en", "de"];
$data = [];
foreach ($langs as $l) {
    $data[$l] = require "app/src/i18n/languages/$l.php";
}
function keyTree(array $arr): array {
    $out = [];
    foreach ($arr as $k => $v) {
        $out[] = is_array($v) ? [$k => keyTree($v)] : $k;
    }
    return $out;
}
$ref = keyTree($data["fr"]);
$ok = true;
foreach (["en", "de"] as $l) {
    if (keyTree($data[$l]) !== $ref) {
        fwrite(STDERR, "Mismatch between fr.php and $l.php\n");
        $ok = false;
    }
}
exit($ok ? 0 : 1);
'
```

The command must exit with code `0` before you finish.

---

## 3. Organization: by file, then by section in page order

Group keys in the following order:

1. `// Shared static copy` — global keys (`lang`, `back`, `cancel`, `site_description`, footer, etc.).
2. **Page-specific sections** — ordered by file (`index.php`, `wardrobe.php`, `addItem.php`, `generateOutfit.php`, etc.), and within each file, ordered **top-to-bottom as elements appear on the page**.
   - Use English comments in the format `// <file.php>: <section>` (e.g., `// index.php: header and hero`, `// addItem.php: category-select form group`).
   - When a key is shared across multiple pages, place it at its first appearance and name the pages in the comment (e.g., `// addItem.php and generateOutfit.php: season-select form groups`).
3. **Error messages** — every `err_*` key, in one block at the very end of the file, ordered by file and form/flow order (`// Error messages: <file.php> <section>`). Reuse an existing key before adding one; `err_unknown` covers every failure the user can't act on.

### Key naming

- Use `snake_case` English keys across all 3 files.
- Follow existing prefixes: `nav_*`, `btn_*`, `filter_*`, `season_*`, `harmony_*`, `err_*`.

---

## 4. Vocabulary, tone, and brand

### No AI vocabulary

**Déjà-vu is not an AI tool.** It pairs clothes using a weighted matching algorithm.

- **Avoid** AI or tech-hype wording in all 3 languages:
  - EN: *generate*, *AI*, *agent*, *assistant*, *smart*, *intelligent*, *prompt*, *model*, *magic*
  - FR: *générer*, *IA*, *agent*, *assistant*, *intelligent*, *prompt*, *modèle*, *magique*
  - DE: *generieren*, *KI*, *Agent*, *Assistent*, *smart*, *intelligent*, *Prompt*, *Modell*, *magisch*
- **Use** everyday styling verbs instead:
  - EN: *create*, *compose*, *build*, *pick* (an outfit)
  - FR: *créer*, *composer*, *choisir* (une tenue / un outfit)
  - DE: *zusammenstellen*, *erstellen*, *auswählen* (ein Outfit)

### Brand & product terms

- **Brand name**: Always write **Déjà-vu** untranslated, with the exact accent and capitalization, in all 3 languages.
- **French `tenue` / `outfit`**: Varying between *tenue* and *outfit* in French is intentional and encouraged to avoid repetition on the same page.

### Tone & form of address

- Use a friendly, **informal** register consistently:
  - FR: **`tu`** (never mix with `vous`)
  - DE: **`du`** (never mix with `Sie`)
  - EN: direct, conversational second person (`you`)

### No technical jargon in user-facing copy

Keep labels and error messages plain and understandable to end users. Avoid exposing internal or implementation terms such as `API`, `seed item`, `endpoint`, `database`, or raw technical errors.
