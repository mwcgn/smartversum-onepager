# SmartVersum Onepager

Schlankes WordPress-Theme für die SmartVersum Gruppe. Keine Plugins, keine Cookies, keine externen Dienste.

```
theme/smartversum/     WordPress-Theme
  front-page.php       Onepager
  header.php           Umzugsbanner und Logo
  footer.php           Fußzeile, Fenster für Impressum und Datenschutz
  functions.php        Standardtexte und Customizer-Felder
  template-parts/      impressum.php, datenschutz.php
  assets/              CSS, JS, Schrift, Logo
docs/                  statische Vorschau für GitHub Pages
tools/                 Skript, das docs/ aus dem Theme baut
```

## Vorschau über GitHub Pages

1. Repository anlegen und diesen Ordner hochladen.
2. Settings > Pages > Source: „Deploy from a branch“, Branch `main`, Ordner `/docs`.
3. Nach etwa einer Minute ist die Vorschau unter `https://<name>.github.io/<repo>/` erreichbar.

GitHub Pages führt kein PHP aus, deshalb liegt in `docs/` eine fertige HTML-Fassung. Sie ist auf `noindex` gestellt. Im kostenlosen GitHub-Tarif muss das Repository für Pages öffentlich sein.

Nach Änderungen am Theme neu bauen:

```
php tools/build-preview.php
php tools/build-preview.php https://adresse-des-kundenportals
```

## Installation in WordPress

1. Den Ordner `theme/smartversum` als ZIP packen.
2. Design > Themes > Theme hinzufügen > Theme hochladen, dann aktivieren.
3. Sprache der Website auf Deutsch stellen (Einstellungen > Allgemein).

## Texte ändern

Design > Customizer > „SmartVersum Inhalte“: Umzugsbanner (Text, an/aus), Überschrift, Slogan, Hinweis zur neuen Website, Unternehmenstext, Adresse des Kundenportals, Telefon und E-Mail. Sobald die Portaladresse eingetragen ist, erscheinen der Knopf und der Link im Kopf.

Impressum und Datenschutz stehen in `template-parts/`.

## Schrift

Hanken Grotesk, SIL Open Font License 1.1, lokal eingebunden.
