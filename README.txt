Krátké vysvětlení souborů (1-2 věty každý):
- eshop_database.sql: SQL skript vytvoří databázi a tabulky produkt, zakaznik, objednavka, polozka_objednavky plus vzorová data.
- db.php: Připojení k MySQL přes mysqli, použijte konfiguraci podle svého serveru.
- index.php: Hlavní stránka, vypíše produkty a umožní přidat do košíku přes session.
- cart.php: Zobrazení košíku, odstranění položky nebo vyprázdnění košíku a přechod k objednávce.
- checkout.php: Formulář pro zákazníka, uložení do tabulek zakaznik, objednavka a polozka_objednavky, po odeslání se košík vyprázdní.
- admin.php: Seznam objednávek pro administrátora s možností změnit stav objednávky.
Použití: Naimportujte eshop_database.sql do MySQL, upravte db.php přihlašovací údaje, vložte soubory do webrootu (PHP 7.4+).
