# Hungarian Content Rule

## ALWAYS use proper Hungarian characters with diacritics

When writing ANY Hungarian text content, ALWAYS use the correct accented characters:

| Without accent | With accent |
|----------------|-------------|
| a | á |
| e | é |
| i | í |
| o | ó, ö, ő |
| u | ú, ü, ű |

## Common Hungarian words - CORRECT spelling:

- Segítség (NOT Segitseg)
- Licenc (correct as-is)
- Kreditpont (correct as-is)
- Áttekintés (NOT Attekintes)
- Beállítások (NOT Beallitasok)
- Első lépések (NOT Elso lepesek)
- Profil (correct as-is)
- Megújítás (NOT Megujitas)
- Gyűjtés (NOT Gyujtes)
- Tananyagok (correct as-is)
- Kurzus (correct as-is)
- Indítás (NOT Inditas)
- Megtekintés (NOT Megtekintes)
- Videó (NOT Video)
- Vizsgák (NOT Vizsgak)
- Típusok (NOT Tipusok)
- Vizsgázás (NOT Vizsgazas)
- Menete (correct as-is)
- Rólunk (NOT Rolunk)

## File encoding

- All PHP, Blade, and text files MUST be UTF-8 encoded
- HTML files must have: `<meta charset="utf-8">`
- Database connections must use: `'charset' => 'utf8mb4'`

## Verification

Before completing any task with Hungarian content:
1. Check all text for missing diacritics
2. Verify UTF-8 encoding
3. Test rendering in browser

## Apply to:

- View files (.blade.php)
- Controller content arrays
- Language files
- Database seeders
- Migration comments
- README and documentation
