# SmartVersum Onepager

Schlankes WordPress-Theme für die SmartVersum Gruppe. Keine Besucher-Cookies, keine externen Dienste.

```
theme/smartversum/     WordPress-Theme
  front-page.php       Onepager
  header.php           Umzugsbanner und Logo
  footer.php           Fußzeile, Fenster für Impressum und Datenschutz
  functions.php        Standardtexte und Customizer-Felder
  template-parts/      impressum.php, datenschutz.php
  assets/              CSS, JS, Schrift, Logo
plugins/b2b-security/  Security-Plugin (XML-RPC, Benutzernamen, Header)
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
```

## Installation in WordPress

1. Den Ordner `theme/smartversum` als ZIP packen.
2. Design > Themes > Theme hinzufügen > Theme hochladen, dann aktivieren.
3. Das Security-Plugin installieren: Ordner `plugins/b2b-security` als ZIP über Plugins > Plugin hochladen, dann aktivieren. Alternativ die Datei `b2b-security.php` nach `wp-content/mu-plugins/` kopieren, dann lässt es sich im Backend nicht abschalten.
4. Sprache der Website auf Deutsch stellen (Einstellungen > Allgemein).

## Texte ändern

Design > Customizer > „SmartVersum Inhalte“: Umzugsbanner (Text, an/aus), Überschrift, Name und Slogan (für Browser-Tab, Suchmaschinen und geteilte Links), Hinweis zur neuen Website, Unternehmenstext, Adresse des Kundenportals, Telefon und E-Mail. Ist die Portaladresse leer, verschwinden der Knopf und der Link im Kopf.

Impressum und Datenschutz stehen in `template-parts/`.

## Dark Mode

Die Seite folgt automatisch der Geräteeinstellung. Beide Farbsätze stehen oben in `assets/css/main.css`.

## Logo

`logo.svg` für hellen, `logo-auf-dunkel.svg` für dunklen Hintergrund. Wortmarke in beiden Dateien gleich (`#f3183d`, `#989e90`), nur der Slogan wechselt zwischen Dunkel- und Hellgrau. Der Slogan ist als Pfad fest eingebaut (Source Sans 3, SIL Open Font License 1.1).

## Favicon

`favicon.svg` und `apple-touch-icon.png` zeigen das S aus der Wortmarke. Ein Website-Icon aus dem Customizer ersetzt beide.

## Schrift

Hanken Grotesk, SIL Open Font License 1.1, lokal eingebunden.

## Sicherheit

- Das Theme enthält keine Zugangsdaten. Kommen später API-Schlüssel oder SMTP-Daten dazu, gehören sie als Konstanten in die `wp-config.php` auf dem Server, nie ins Theme oder in dieses Repository.
- Es gibt kein Formular, keinen Datei-Upload und keinen Mail-Versand durch das Theme. WordPress selbst verschickt aber System-Mails, etwa zum Zurücksetzen des Passworts. Dafür SMTP einrichten.
- Kommt ein Formular dazu: Dateitypen begrenzen (z. B. PDF und DOCX), serverseitig prüfen, Honeypot als Spam-Schutz.
