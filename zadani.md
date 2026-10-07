# zadání semestrální práce


## 1. Název a cíl

**Název aplikace:** Akvárium vzkazů

Cílem je vytvoření webu pro psaní krátkých pozitivních vzkazů (ve formě virtuálních rybiček) a upoutání pozornosti na charitativní organizace. Nepřihlášený uživatel bude si bude moct prohlížet vzkazy plavající v akvárium a starší v archivu. Na spodní části obrazovky bude odkaz na charitu. Po registraci bude moct uživatel vytvořit svůj vlastní vzkaz a mazat ho či upravovat. Administrátor bude moct vzkazy mazat.  

## 2. Rozsah aplikace

Aplikace umožní:

- veřejně zobrazovat krátké vzkazy;
- registrovat a přihlašovat uživatele;
- vytvářet, zobrazovat, upravovat a mazat vzkazy;
- zobrazovat archiv vzkazů;
- zobrazovat 10 nejnovějších vzkazů v “akvárium” na hlavní stránce;
- zobrazovat odkaz na charitu výběru;

## 3. Uživatelské role

| Role | Oprávnění |
| --- | --- |
| Nepřihlášený návštěvník | Prohlížen vzkazů v akvárku a archivu, může se registrovat a přihlásit. |
| Přihlášený host | Navíc vytváří vzkazy a vybírá si vzhled své rybičky, spravuje svůj profil a svoje rezervace. |
| Správce | Navíc může mazat rybičky a uživatelské účty. |

## 4. Stránky aplikace

### Veřejné stránky

| Stránka | Obsah a chování |
| --- | --- |
| Akvárko | Hlavní stránka s akvárkem ve kterém plave 10 nejnovějších rybiček, odkaz na charitu, odkaz na stránku archiv a vytvoření rybiček. |
| Archiv | Starší rybičky se vzkazy. |
| O akvárku | Krátký text o motivaci tvorby akvárka a o charitách na které odkazují. |
| Tvorba rybičky | Nepřihlášeného uživatele vybídneme k přihlášení. Přihlášenému zobrazíme formulář na výběr barvy rybičky a krátký vzkaz. |
| Registrace | Vytvoření účtu a zobrazení validačních chyb u příslušných polí. |
| Přihlášení | Přihlášení uživatelským jménem a heslem, případně návrat na původně požadovanou stránku. |

### Stránky přihlášeného hosta

| Stránka | Obsah a chování |
| --- | --- |
| Profil | Údaje uživatele, změna hesla a seznam rybiček. |
| Úprava rybičky | Stejná pravidla a formulářová pole jako při vytvoření rezervace. |

### Stránky správce

| Stránka | Obsah a chování |
| --- | --- |
| Správa rezervací | Seznam všech vzkazů, hledání podle uživatelského jména, změna stavu. |
| Správa uživatelů | Seznam účtů, změna role a smazání účtu. |
| Detail uživatele | Údaje vybraného účtu a jeho Vzkazy. |

## 5. Datový model

### Uživatel

- přihlašovací jméno — unikátní a používané k přihlášení;
- otisk hesla;
- role (`user` nebo `admin`);
- datum a čas registrace.

### Vzkaz

- titulek
- text
- autor
- datum vytvoření
- barva rybičky

## 6. Validace

### Registrace

- přihlašovací jméno je unikátní
- heslo má alespoň 8 znaků;
- heslo a jeho potvrzení se shodují.

### Vzkaz

- text (vzkaz) maximálně 300 znaků dlouhý
- text nesmí být prázdný

## 7. Co není součástí práce

- možnost vybrat jakoukoli barvu rybičky
- přímé posílání peněz na charitu
- vícejazyčnost.
