"""Build a clean htdocs archive for a new InfinityFree installation."""
from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "grand-line-htdocs.zip"


def build():
    with ZipFile(OUTPUT, "w", compression=ZIP_DEFLATED) as archive:
        for folder in ("public_html", "app", "views"):
            for path in sorted((ROOT / folder).rglob("*")):
                if not path.is_file() or path.is_symlink():
                    continue
                relative = path.relative_to(ROOT).as_posix()
                if relative.startswith("public_html/uploads/"):
                    continue
                if folder == "public_html":
                    target = relative.removeprefix("public_html/")
                else:
                    target = "private/" + relative

                data = path.read_bytes()
                if path.suffix == ".php":
                    data = data.replace(b"'/../app/bootstrap.php'", b"'/private/app/bootstrap.php'")
                    data = data.replace(b"'/public_html/uploads/'", b"'/../uploads/'")
                    data = data.replace(b"'/public_html/'", b"'/../'")
                archive.writestr(target, data)

        archive.write(ROOT / "config.example.php", "private/config.example.php")
        archive.writestr("private/.htaccess", "Deny from all\n")
        archive.writestr("uploads/.htaccess", '<FilesMatch "\\.(php[0-9]?|phtml|phar)$">\nDeny from all\n</FilesMatch>\n')
        archive.writestr(".htaccess", "DirectoryIndex index.php\nRewriteEngine On\nRewriteRule ^private(/|$) - [F,L,NC]\n")
    print(OUTPUT)


if __name__ == "__main__":
    build()
