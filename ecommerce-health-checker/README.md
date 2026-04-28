# E-Commerce Health Checker

Tool PHP da riga di comando che analizza feed prodotti (CSV/XML) e genera un report HTML interattivo con punteggio 0–100 sulla qualità del catalogo.

## Requisiti

- PHP 7.4+
- Nessuna dipendenza esterna

## Utilizzo

```bash
php check.php <file.csv|file.xml> [--output=report.html]
```

**Esempi:**

```bash
# Analizza un CSV, salva report.html
php check.php sample/products.csv

# Analizza un feed XML con output personalizzato
php check.php sample/feed.xml --output=report-xml.html
```

## Check eseguiti

| Check | Tipo | Descrizione |
|---|---|---|
| Nome mancante | Errore | Prodotti senza nome |
| Immagine mancante | Errore | Prodotti senza URL immagine |
| SKU mancante | Errore | Prodotti senza identificatore |
| Descrizione breve | Warning | Descrizione assente o < 30 caratteri |
| Prezzo anomalo | Warning | Prezzo null, zero/negativo, anomalo vs mediana |
| Duplicati | Warning | SKU o nomi identici |

## Struttura

```
ecommerce-health-checker/
├── check.php          ← entry point
├── src/
│   ├── Parser/
│   │   ├── CsvParser.php
│   │   └── XmlParser.php
│   ├── Checker/
│   │   └── HealthChecker.php
│   └── Report/
│       ├── HtmlReport.php
│       └── CliReport.php
└── sample/
    ├── products.csv
    └── feed.xml
```

## Exit codes

- `0` — successo
- `1` — errore (file non trovato, estensione non supportata, errore di scrittura)
