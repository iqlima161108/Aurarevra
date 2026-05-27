from __future__ import annotations

import math
import shutil
import textwrap
from pathlib import Path

from docx import Document
from docx.enum.section import WD_SECTION
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Inches, Pt, RGBColor
from PIL import Image, ImageDraw, ImageFont


ROOT = Path(__file__).resolve().parents[1]
OUT_DIR = ROOT / "docs" / "aurarevra_diagram_sistem"
DOCX_WORKSPACE = OUT_DIR / "Aurarevra_Diagram_Sistem.docx"
DOCS_DIR = Path(r"C:\Users\hpcib\Documents")
DOCX_DOCUMENTS = DOCS_DIR / "Aurarevra_Diagram_Sistem.docx"

COLORS = {
    "ink": "#0F172A",
    "muted": "#475569",
    "line": "#334155",
    "blue": "#2563EB",
    "blue_light": "#DBEAFE",
    "cyan": "#0891B2",
    "cyan_light": "#CFFAFE",
    "emerald": "#059669",
    "emerald_light": "#D1FAE5",
    "amber": "#D97706",
    "amber_light": "#FEF3C7",
    "rose": "#E11D48",
    "rose_light": "#FFE4E6",
    "slate_light": "#F1F5F9",
    "paper": "#FFFFFF",
    "border": "#CBD5E1",
}


def hex_to_rgb(value: str) -> tuple[int, int, int]:
    value = value.lstrip("#")
    return tuple(int(value[i : i + 2], 16) for i in (0, 2, 4))


def font(size: int, bold: bool = False) -> ImageFont.FreeTypeFont:
    candidates = [
        r"C:\Windows\Fonts\arialbd.ttf" if bold else r"C:\Windows\Fonts\arial.ttf",
        r"C:\Windows\Fonts\calibrib.ttf" if bold else r"C:\Windows\Fonts\calibri.ttf",
        r"C:\Windows\Fonts\segoeuib.ttf" if bold else r"C:\Windows\Fonts\segoeui.ttf",
    ]
    for candidate in candidates:
        path = Path(candidate)
        if path.exists():
            return ImageFont.truetype(str(path), size=size)
    return ImageFont.load_default()


def text_size(draw: ImageDraw.ImageDraw, text: str, fnt: ImageFont.ImageFont) -> tuple[int, int]:
    box = draw.textbbox((0, 0), text, font=fnt)
    return box[2] - box[0], box[3] - box[1]


def wrap_lines(draw: ImageDraw.ImageDraw, text: str, fnt: ImageFont.ImageFont, max_width: int) -> list[str]:
    result: list[str] = []
    for raw in text.split("\n"):
        if not raw:
            result.append("")
            continue
        words = raw.split()
        line = ""
        for word in words:
            candidate = word if not line else f"{line} {word}"
            if text_size(draw, candidate, fnt)[0] <= max_width:
                line = candidate
            else:
                if line:
                    result.append(line)
                if text_size(draw, word, fnt)[0] <= max_width:
                    line = word
                else:
                    chunks = textwrap.wrap(word, width=max(6, int(max_width / max(fnt.size * 0.55, 1))))
                    result.extend(chunks[:-1])
                    line = chunks[-1] if chunks else ""
        if line:
            result.append(line)
    return result


def draw_centered_text(
    draw: ImageDraw.ImageDraw,
    bbox: tuple[int, int, int, int],
    text: str,
    fnt: ImageFont.ImageFont,
    fill: str = COLORS["ink"],
    line_gap: int = 8,
) -> None:
    x1, y1, x2, y2 = bbox
    max_width = x2 - x1 - 24
    lines = wrap_lines(draw, text, fnt, max_width)
    heights = [text_size(draw, line, fnt)[1] for line in lines]
    total_h = sum(heights) + line_gap * max(0, len(lines) - 1)
    y = y1 + (y2 - y1 - total_h) / 2
    for line, h in zip(lines, heights):
        w, _ = text_size(draw, line, fnt)
        draw.text((x1 + (x2 - x1 - w) / 2, y), line, font=fnt, fill=hex_to_rgb(fill))
        y += h + line_gap


def draw_title(draw: ImageDraw.ImageDraw, title: str, subtitle: str, w: int) -> None:
    title_font = font(52, True)
    sub_font = font(28)
    tw, _ = text_size(draw, title, title_font)
    draw.text(((w - tw) / 2, 38), title, font=title_font, fill=hex_to_rgb(COLORS["ink"]))
    sw, _ = text_size(draw, subtitle, sub_font)
    draw.text(((w - sw) / 2, 105), subtitle, font=sub_font, fill=hex_to_rgb(COLORS["muted"]))


def draw_round_box(
    draw: ImageDraw.ImageDraw,
    bbox: tuple[int, int, int, int],
    title: str,
    lines: list[str] | None = None,
    fill: str = COLORS["paper"],
    outline: str = COLORS["line"],
    title_fill: str | None = None,
    title_color: str = COLORS["ink"],
    radius: int = 28,
    title_size: int = 30,
    body_size: int = 24,
) -> None:
    x1, y1, x2, y2 = bbox
    draw.rounded_rectangle(bbox, radius=radius, fill=hex_to_rgb(fill), outline=hex_to_rgb(outline), width=4)
    title_font = font(title_size, True)
    body_font = font(body_size)
    if title_fill:
        draw.rounded_rectangle((x1, y1, x2, min(y2, y1 + 62)), radius=radius, fill=hex_to_rgb(title_fill))
        draw.rectangle((x1, y1 + 32, x2, min(y2, y1 + 62)), fill=hex_to_rgb(title_fill))
        draw.line((x1, y1 + 62, x2, y1 + 62), fill=hex_to_rgb(outline), width=3)
        ty = y1 + 14
    else:
        ty = y1 + 18
    draw.text((x1 + 22, ty), title, font=title_font, fill=hex_to_rgb(title_color))
    if not lines:
        return
    y = y1 + (76 if title_fill else 70)
    max_width = x2 - x1 - 44
    for line in lines:
        if y > y2 - 26:
            break
        wrapped = wrap_lines(draw, line, body_font, max_width)
        for part in wrapped:
            draw.text((x1 + 24, y), part, font=body_font, fill=hex_to_rgb(COLORS["ink"]))
            y += body_size + 8
        y += 4


def draw_process(
    draw: ImageDraw.ImageDraw,
    center: tuple[int, int],
    size: tuple[int, int],
    text: str,
    fill: str = COLORS["blue_light"],
    outline: str = COLORS["blue"],
    text_fill: str = COLORS["ink"],
    fnt_size: int = 28,
) -> tuple[int, int, int, int]:
    cx, cy = center
    w, h = size
    bbox = (cx - w // 2, cy - h // 2, cx + w // 2, cy + h // 2)
    draw.rounded_rectangle(bbox, radius=36, fill=hex_to_rgb(fill), outline=hex_to_rgb(outline), width=4)
    draw_centered_text(draw, bbox, text, font(fnt_size, True), fill=text_fill)
    return bbox


def draw_external(
    draw: ImageDraw.ImageDraw,
    bbox: tuple[int, int, int, int],
    text: str,
    fill: str = COLORS["slate_light"],
    outline: str = COLORS["line"],
) -> None:
    draw.rectangle(bbox, fill=hex_to_rgb(fill), outline=hex_to_rgb(outline), width=4)
    draw_centered_text(draw, bbox, text, font(30, True))


def draw_data_store(
    draw: ImageDraw.ImageDraw,
    bbox: tuple[int, int, int, int],
    label: str,
    fill: str = "#F8FAFC",
    outline: str = COLORS["line"],
) -> None:
    x1, y1, x2, y2 = bbox
    draw.rectangle(bbox, fill=hex_to_rgb(fill), outline=hex_to_rgb(outline), width=4)
    draw.line((x1 + 28, y1, x1 + 28, y2), fill=hex_to_rgb(outline), width=4)
    draw_centered_text(draw, (x1 + 34, y1 + 4, x2 - 8, y2 - 4), label, font(24, True))


def arrow_head(start: tuple[int, int], end: tuple[int, int], size: int = 18) -> list[tuple[float, float]]:
    sx, sy = start
    ex, ey = end
    angle = math.atan2(ey - sy, ex - sx)
    return [
        (ex, ey),
        (ex - size * math.cos(angle - math.pi / 6), ey - size * math.sin(angle - math.pi / 6)),
        (ex - size * math.cos(angle + math.pi / 6), ey - size * math.sin(angle + math.pi / 6)),
    ]


def draw_arrow(
    draw: ImageDraw.ImageDraw,
    start: tuple[int, int],
    end: tuple[int, int],
    label: str | None = None,
    color: str = COLORS["line"],
    width: int = 5,
    label_offset: tuple[int, int] = (0, 0),
    label_size: int = 22,
) -> None:
    draw.line((start, end), fill=hex_to_rgb(color), width=width)
    draw.polygon(arrow_head(start, end), fill=hex_to_rgb(color))
    if label:
        fnt = font(label_size, True)
        mx = (start[0] + end[0]) / 2 + label_offset[0]
        my = (start[1] + end[1]) / 2 + label_offset[1]
        lines = wrap_lines(draw, label, fnt, 320)
        h = len(lines) * (label_size + 6)
        widths = [text_size(draw, line, fnt)[0] for line in lines]
        box = (mx - max(widths) / 2 - 12, my - h / 2 - 8, mx + max(widths) / 2 + 12, my + h / 2 + 8)
        draw.rounded_rectangle(box, radius=12, fill=hex_to_rgb("#FFFFFF"), outline=hex_to_rgb(COLORS["border"]), width=2)
        y = box[1] + 8
        for line in lines:
            w, _ = text_size(draw, line, fnt)
            draw.text((mx - w / 2, y), line, font=fnt, fill=hex_to_rgb(color))
            y += label_size + 6


def draw_poly_arrow(
    draw: ImageDraw.ImageDraw,
    points: list[tuple[int, int]],
    label: str | None = None,
    color: str = COLORS["line"],
    width: int = 5,
    label_at: tuple[int, int] | None = None,
) -> None:
    for a, b in zip(points, points[1:]):
        draw.line((a, b), fill=hex_to_rgb(color), width=width)
    draw.polygon(arrow_head(points[-2], points[-1]), fill=hex_to_rgb(color))
    if label and label_at:
        draw_arrow(draw, label_at, label_at, label=label, color=color, width=0)


def draw_diamond(
    draw: ImageDraw.ImageDraw,
    center: tuple[int, int],
    size: tuple[int, int],
    text: str,
    fill: str = COLORS["amber_light"],
    outline: str = COLORS["amber"],
) -> tuple[int, int, int, int]:
    cx, cy = center
    w, h = size
    pts = [(cx, cy - h // 2), (cx + w // 2, cy), (cx, cy + h // 2), (cx - w // 2, cy)]
    draw.polygon(pts, fill=hex_to_rgb(fill), outline=hex_to_rgb(outline))
    draw.line(pts + [pts[0]], fill=hex_to_rgb(outline), width=4)
    bbox = (cx - w // 2 + 28, cy - h // 2 + 24, cx + w // 2 - 28, cy + h // 2 - 24)
    draw_centered_text(draw, bbox, text, font(24, True))
    return (cx - w // 2, cy - h // 2, cx + w // 2, cy + h // 2)


def draw_actor(draw: ImageDraw.ImageDraw, x: int, y: int, label: str, color: str = COLORS["ink"]) -> None:
    c = hex_to_rgb(color)
    draw.ellipse((x - 28, y, x + 28, y + 56), outline=c, width=5)
    draw.line((x, y + 56, x, y + 155), fill=c, width=5)
    draw.line((x - 58, y + 92, x + 58, y + 92), fill=c, width=5)
    draw.line((x, y + 155, x - 54, y + 235), fill=c, width=5)
    draw.line((x, y + 155, x + 54, y + 235), fill=c, width=5)
    fnt = font(28, True)
    lines = wrap_lines(draw, label, fnt, 210)
    yy = y + 255
    for line in lines:
        w, _ = text_size(draw, line, fnt)
        draw.text((x - w / 2, yy), line, font=fnt, fill=c)
        yy += 34


def draw_usecase(draw: ImageDraw.ImageDraw, center: tuple[int, int], text: str, fill: str, outline: str) -> tuple[int, int, int, int]:
    cx, cy = center
    w, h = 360, 96
    bbox = (cx - w // 2, cy - h // 2, cx + w // 2, cy + h // 2)
    draw.ellipse(bbox, fill=hex_to_rgb(fill), outline=hex_to_rgb(outline), width=4)
    draw_centered_text(draw, bbox, text, font(23, True), fill=COLORS["ink"], line_gap=4)
    return bbox


def new_canvas(w: int, h: int) -> tuple[Image.Image, ImageDraw.ImageDraw]:
    img = Image.new("RGB", (w, h), hex_to_rgb("#FFFFFF"))
    draw = ImageDraw.Draw(img)
    return img, draw


def save(img: Image.Image, name: str) -> Path:
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    path = OUT_DIR / name
    img.save(path, quality=95)
    return path


def erd_diagram() -> Path:
    w, h = 2400, 1900
    img, draw = new_canvas(w, h)
    draw_title(draw, "ERD Perpustakaan Digital Aurarevra", "Entitas utama berdasarkan model, migration, dan database MySQL project", w)

    note = (
        "Role admin, petugas, dan user disimpan di users.role. "
        "Tabel petugas ada di database tetapi belum menjadi relasi utama aplikasi."
    )
    draw_round_box(draw, (610, 160, 1790, 310), "Catatan desain data", [note], fill="#F8FAFC", outline=COLORS["border"], title_size=26, body_size=22)

    users = (80, 380, 570, 920)
    buku = (1830, 380, 2320, 920)
    pem = (780, 440, 1620, 1090)
    koleksi = (80, 1280, 570, 1760)
    ratings = (1830, 1280, 2320, 1760)
    denda = (780, 1280, 1620, 1760)

    draw_round_box(
        draw,
        users,
        "USERS",
        [
            "PK id",
            "nama",
            "email unique",
            "password",
            "role: admin | petugas | user",
            "foto nullable",
            "created_at, updated_at",
        ],
        fill=COLORS["blue_light"],
        outline=COLORS["blue"],
        title_fill="#BFDBFE",
    )
    draw_round_box(
        draw,
        buku,
        "BUKU",
        [
            "PK id_buku",
            "judul, penulis",
            "penerbit",
            "tahun_terbit",
            "stok",
            "deskripsi",
            "cover",
            "created_at, updated_at",
        ],
        fill=COLORS["emerald_light"],
        outline=COLORS["emerald"],
        title_fill="#A7F3D0",
    )
    draw_round_box(
        draw,
        pem,
        "PEMINJAMAN",
        [
            "PK id_pinjam",
            "FK user_id -> users.id",
            "FK buku_id -> buku.id_buku",
            "FK admin_id -> users.id nullable",
            "tgl_peminjaman, tgl_pengembalian",
            "tgl_dikembalikan nullable",
            "status_peminjaman: menunggu/dipinjam/ditolak/dikembalikan",
            "status_pengembalian: belum/menunggu/diterima/ditolak",
            "denda_per_hari, telat_hari, denda_total, status_denda",
        ],
        fill="#FEFCE8",
        outline=COLORS["amber"],
        title_fill=COLORS["amber_light"],
        body_size=22,
    )
    draw_round_box(
        draw,
        koleksi,
        "KOLEKSIS",
        [
            "PK id",
            "FK user_id -> users.id",
            "judul",
            "penulis",
            "genre",
            "gambar",
            "created_at, updated_at",
        ],
        fill="#F0FDFA",
        outline=COLORS["cyan"],
        title_fill=COLORS["cyan_light"],
    )
    draw_round_box(
        draw,
        ratings,
        "RATINGS",
        [
            "PK id",
            "FK user_id -> users.id",
            "FK book_id -> buku.id_buku",
            "rating 1-5",
            "review nullable",
            "created_at, updated_at",
        ],
        fill="#FFF7ED",
        outline="#EA580C",
        title_fill="#FFEDD5",
    )
    draw_round_box(
        draw,
        denda,
        "DENDA / PAYMENT NOTE",
        [
            "Alur aktif memakai kolom denda di peminjaman.",
            "Tabel denda ada di DB/model untuk opsi pembayaran terpisah.",
            "user_id, buku_id, peminjaman_id, total_denda",
            "status_pembayaran, admin_id, bukti_pembayaran",
        ],
        fill=COLORS["rose_light"],
        outline=COLORS["rose"],
        title_fill="#FECDD3",
        body_size=22,
    )

    draw_arrow(draw, (570, 650), (780, 650), "1:N", COLORS["blue"], label_offset=(0, -48), label_size=22)
    draw_arrow(draw, (1830, 650), (1620, 650), "1:N", COLORS["emerald"], label_offset=(0, -48), label_size=22)
    draw_arrow(draw, (325, 920), (325, 1280), "1:N", COLORS["cyan"], label_offset=(0, 0), label_size=22)
    draw_arrow(draw, (2075, 920), (2075, 1280), "1:N", "#EA580C", label_offset=(0, 0), label_size=22)
    draw_arrow(draw, (1200, 1090), (1200, 1280), "0..1", COLORS["rose"], label_offset=(0, 0), label_size=22)

    draw_round_box(
        draw,
        (620, 1120, 1780, 1235),
        "Relasi utama",
        [
            "USERS 1:N PEMINJAMAN, BUKU 1:N PEMINJAMAN, USERS 1:N KOLEKSIS, USERS/BUKU 1:N RATINGS, PEMINJAMAN 0..1 DENDA."
        ],
        fill="#F8FAFC",
        outline=COLORS["border"],
        title_size=24,
        body_size=21,
    )
    return save(img, "01_erd.png")


def usecase_diagram() -> Path:
    w, h = 2300, 1680
    img, draw = new_canvas(w, h)
    draw_title(draw, "Use Case Diagram Digital Library Aurarevra", "Aktor: Guest, User, Admin, dan Petugas", w)

    boundary = (330, 190, 1970, 1540)
    draw.rounded_rectangle(boundary, radius=36, fill=hex_to_rgb("#F8FAFC"), outline=hex_to_rgb(COLORS["line"]), width=5)
    draw.text((boundary[0] + 40, boundary[1] + 28), "Sistem Perpustakaan Digital Aurarevra", font=font(34, True), fill=hex_to_rgb(COLORS["ink"]))

    draw_actor(draw, 145, 320, "Guest")
    draw_actor(draw, 145, 850, "User")
    draw_actor(draw, 2155, 360, "Admin", COLORS["blue"])
    draw_actor(draw, 2155, 900, "Petugas", COLORS["emerald"])

    positions = {
        "Register akun": (610, 330),
        "Login / Logout": (610, 470),
        "Kelola profil": (610, 610),
        "Lihat katalog buku": (1120, 330),
        "Kelola koleksi": (1120, 470),
        "Ajukan peminjaman": (1120, 610),
        "Ajukan pengembalian": (1120, 750),
        "Lihat struk & riwayat": (1120, 890),
        "Beri rating / ulasan": (1120, 1030),
        "Kelola buku": (1620, 330),
        "Lihat data user": (1620, 470),
        "Konfirmasi peminjaman": (1620, 610),
        "Konfirmasi pengembalian": (1620, 750),
        "Kelola denda": (1620, 890),
        "Kelola rating": (1620, 1030),
        "Dashboard & statistik": (1620, 1170),
        "Peraturan / pesan": (1620, 1310),
    }
    usecases: dict[str, tuple[int, int, int, int]] = {}
    for text, pos in positions.items():
        cx, cy = pos
        usecases[text] = (cx - 180, cy - 48, cx + 180, cy + 48)

    def actor_to_uc(actor: tuple[int, int], names: list[str], color: str = COLORS["line"]) -> None:
        ax, ay = actor
        for name in names:
            b = usecases[name]
            target = (b[0], (b[1] + b[3]) // 2) if ax < 1000 else (b[2], (b[1] + b[3]) // 2)
            draw.line((actor, target), fill=hex_to_rgb(color), width=3)

    # Draw associations first, then paint use cases on top so lines never cover labels.
    actor_to_uc((205, 445), ["Register akun", "Login / Logout"])
    actor_to_uc((205, 975), ["Login / Logout", "Kelola profil", "Lihat katalog buku", "Kelola koleksi", "Ajukan peminjaman", "Ajukan pengembalian", "Lihat struk & riwayat", "Beri rating / ulasan"], COLORS["cyan"])
    actor_to_uc((2095, 485), ["Login / Logout", "Kelola buku", "Lihat data user", "Konfirmasi peminjaman", "Konfirmasi pengembalian", "Kelola denda", "Kelola rating", "Dashboard & statistik", "Peraturan / pesan"], COLORS["blue"])
    actor_to_uc((2095, 1025), ["Login / Logout", "Kelola buku", "Lihat data user", "Konfirmasi peminjaman", "Konfirmasi pengembalian", "Kelola denda", "Kelola rating", "Peraturan / pesan"], COLORS["emerald"])

    for text, pos in positions.items():
        fill = COLORS["cyan_light"] if pos[0] < 1300 else COLORS["blue_light"]
        outline = COLORS["cyan"] if pos[0] < 1300 else COLORS["blue"]
        if text in {"Kelola buku", "Konfirmasi peminjaman", "Konfirmasi pengembalian", "Kelola denda", "Kelola rating"}:
            fill, outline = COLORS["emerald_light"], COLORS["emerald"]
        usecases[text] = draw_usecase(draw, pos, text, fill, outline)

    return save(img, "02_usecase.png")


def activity_user_diagram() -> Path:
    w, h = 1800, 2360
    img, draw = new_canvas(w, h)
    draw_title(draw, "Activity Diagram - User", "Alur anggota dari login sampai rating buku", w)

    lanes = [(60, 190, 600, "USER"), (600, 190, 1200, "SISTEM"), (1200, 190, 1740, "ADMIN / PETUGAS")]
    for x1, y1, x2, title in lanes:
        draw.rectangle((x1, y1, x2, h - 70), fill=hex_to_rgb("#F8FAFC"), outline=hex_to_rgb(COLORS["border"]), width=3)
        draw.rectangle((x1, y1, x2, y1 + 70), fill=hex_to_rgb("#E2E8F0"), outline=hex_to_rgb(COLORS["border"]), width=3)
        draw_centered_text(draw, (x1, y1, x2, y1 + 70), title, font(28, True))

    def box(lane: int, y: int, text: str, fill: str = COLORS["paper"], outline: str = COLORS["line"]) -> tuple[int, int, int, int]:
        x1 = lanes[lane][0] + 45
        x2 = lanes[lane][2] - 45
        return draw_process(draw, ((x1 + x2) // 2, y), (x2 - x1, 92), text, fill, outline, fnt_size=22)

    b1 = box(0, 320, "Buka aplikasi\nAurarevra", COLORS["cyan_light"], COLORS["cyan"])
    b2 = box(1, 450, "Tampilkan login\natau register", COLORS["blue_light"], COLORS["blue"])
    b3 = box(0, 580, "Login / register", COLORS["cyan_light"], COLORS["cyan"])
    b4 = box(1, 710, "Validasi akun\nrole user", COLORS["blue_light"], COLORS["blue"])
    b5 = box(0, 840, "Masuk landing\natau dashboard", COLORS["cyan_light"], COLORS["cyan"])
    b6 = box(0, 970, "Cari buku di\nkatalog", COLORS["cyan_light"], COLORS["cyan"])
    b7 = box(1, 1100, "Tampilkan detail,\nstok, dan rating", COLORS["blue_light"], COLORS["blue"])
    b8 = box(0, 1230, "Ajukan\npeminjaman", COLORS["cyan_light"], COLORS["cyan"])
    b9 = box(1, 1360, "Simpan status\nmenunggu", COLORS["blue_light"], COLORS["blue"])
    b10 = box(2, 1490, "Review pengajuan\npinjam", COLORS["emerald_light"], COLORS["emerald"])
    d1 = draw_diamond(draw, (1470, 1640), (350, 150), "Disetujui?")
    b11 = box(1, 1790, "Kurangi stok,\nstatus dipinjam", COLORS["blue_light"], COLORS["blue"])
    b12 = box(0, 1920, "Lihat struk,\najukan kembali", COLORS["cyan_light"], COLORS["cyan"])
    b13 = box(2, 2045, "Review kembali:\nterima/tolak", COLORS["emerald_light"], COLORS["emerald"])
    b14 = box(1, 2140, "Tambah stok,\nhitung denda,\naktifkan rating", COLORS["blue_light"], COLORS["blue"])
    b15 = box(0, 2240, "Beri rating /\nulasan", COLORS["cyan_light"], COLORS["cyan"])

    points = [
        ((330, 366), (900, 404)),
        ((900, 496), (330, 534)),
        ((330, 626), (900, 664)),
        ((900, 756), (330, 794)),
        ((330, 886), (330, 924)),
        ((330, 1016), (900, 1054)),
        ((900, 1146), (330, 1184)),
        ((330, 1276), (900, 1314)),
        ((900, 1406), (1470, 1444)),
        ((1470, 1536), (1470, 1565)),
        ((1295, 1640), (900, 1744)),
        ((900, 1836), (330, 1874)),
        ((330, 1966), (1470, 1999)),
        ((1470, 2091), (900, 2094)),
        ((645, 2140), (555, 2240)),
    ]
    for start, end in points:
        draw_arrow(draw, start, end, color=COLORS["line"], width=4)
    draw_arrow(draw, (1645, 1640), (1645, 1735), "Tidak", COLORS["rose"], label_offset=(-70, -5), label_size=20)
    draw_arrow(draw, (1645, 1735), (520, 1735), color=COLORS["rose"], width=4)
    draw_arrow(draw, (520, 1735), (330, 1874), color=COLORS["rose"], width=4)
    draw.text((975, 1630), "Ya", font=font(22, True), fill=hex_to_rgb(COLORS["emerald"]))
    draw.text((1325, 1720), "Tidak", font=font(22, True), fill=hex_to_rgb(COLORS["rose"]))

    return save(img, "03_activity_user.png")


def activity_admin_diagram() -> Path:
    w, h = 1800, 1800
    img, draw = new_canvas(w, h)
    draw_title(draw, "Activity Diagram - Admin", "Alur kerja admin: master data, sirkulasi, denda, dan laporan", w)

    lanes = [(60, 190, 620, "ADMIN"), (620, 190, 1180, "SISTEM"), (1180, 190, 1740, "DATABASE")]
    for x1, y1, x2, title in lanes:
        draw.rectangle((x1, y1, x2, h - 70), fill=hex_to_rgb("#F8FAFC"), outline=hex_to_rgb(COLORS["border"]), width=3)
        draw.rectangle((x1, y1, x2, y1 + 70), fill=hex_to_rgb("#DBEAFE"), outline=hex_to_rgb(COLORS["border"]), width=3)
        draw_centered_text(draw, (x1, y1, x2, y1 + 70), title, font(28, True))

    def box(lane: int, y: int, text: str, fill: str = COLORS["paper"], outline: str = COLORS["line"]) -> tuple[int, int, int, int]:
        x1 = lanes[lane][0] + 45
        x2 = lanes[lane][2] - 45
        return draw_process(draw, ((x1 + x2) // 2, y), (x2 - x1, 96), text, fill, outline, fnt_size=22)

    b1 = box(0, 320, "Login admin", COLORS["blue_light"], COLORS["blue"])
    b2 = box(1, 450, "Validasi role\nadmin", COLORS["blue_light"], COLORS["blue"])
    b3 = box(0, 580, "Dashboard admin\nstatistik ringkas", COLORS["blue_light"], COLORS["blue"])
    d = draw_diamond(draw, (340, 740), (380, 165), "Pilih menu")

    m1 = box(0, 930, "Kelola buku:\ntambah / hapus", "#E0F2FE", COLORS["cyan"])
    s1 = box(1, 930, "Validasi input\ncover & stok", "#E0F2FE", COLORS["cyan"])
    db1 = box(2, 930, "Update tabel buku\n& file cover", "#E0F2FE", COLORS["cyan"])

    m2 = box(0, 1120, "Konfirmasi\npeminjaman", COLORS["amber_light"], COLORS["amber"])
    s2 = box(1, 1120, "Setujui / tolak\ncek stok", COLORS["amber_light"], COLORS["amber"])
    db2 = box(2, 1120, "Update peminjaman\n& stok buku", COLORS["amber_light"], COLORS["amber"])

    m3 = box(0, 1310, "Konfirmasi\npengembalian", COLORS["emerald_light"], COLORS["emerald"])
    s3 = box(1, 1310, "Hitung telat\n& denda", COLORS["emerald_light"], COLORS["emerald"])
    db3 = box(2, 1310, "Tambah stok,\nstatus kembali,\ndenda", COLORS["emerald_light"], COLORS["emerald"])

    m4 = box(0, 1500, "Rating, user,\nriwayat, pesan", COLORS["rose_light"], COLORS["rose"])
    s4 = box(1, 1500, "Tampilkan / ubah\n/ hapus data", COLORS["rose_light"], COLORS["rose"])
    db4 = box(2, 1500, "Baca users,\nratings,\npeminjaman", COLORS["rose_light"], COLORS["rose"])

    draw_arrow(draw, (340, 368), (900, 404))
    draw_arrow(draw, (900, 496), (340, 534))
    draw_arrow(draw, (340, 628), (340, 658))
    for y in [930, 1120, 1310, 1500]:
        draw_poly_arrow(draw, [(340, 822), (95, 822), (95, y), (105, y)], color=COLORS["line"], width=3)
        draw_arrow(draw, (595, y), (645, y), color=COLORS["line"], width=4)
        draw_arrow(draw, (1155, y), (1205, y), color=COLORS["line"], width=4)

    return save(img, "04_activity_admin.png")


def activity_petugas_diagram() -> Path:
    w, h = 1800, 1720
    img, draw = new_canvas(w, h)
    draw_title(draw, "Activity Diagram - Petugas", "Alur kerja operasional petugas perpustakaan", w)

    lanes = [(60, 190, 620, "PETUGAS"), (620, 190, 1180, "SISTEM"), (1180, 190, 1740, "DATA")]
    for x1, y1, x2, title in lanes:
        draw.rectangle((x1, y1, x2, h - 70), fill=hex_to_rgb("#F8FAFC"), outline=hex_to_rgb(COLORS["border"]), width=3)
        draw.rectangle((x1, y1, x2, y1 + 70), fill=hex_to_rgb("#D1FAE5"), outline=hex_to_rgb(COLORS["border"]), width=3)
        draw_centered_text(draw, (x1, y1, x2, y1 + 70), title, font(28, True))

    def box(lane: int, y: int, text: str, fill: str = COLORS["paper"], outline: str = COLORS["line"]) -> tuple[int, int, int, int]:
        x1 = lanes[lane][0] + 45
        x2 = lanes[lane][2] - 45
        return draw_process(draw, ((x1 + x2) // 2, y), (x2 - x1, 92), text, fill, outline, fnt_size=22)

    b1 = box(0, 320, "Login petugas", COLORS["emerald_light"], COLORS["emerald"])
    b2 = box(1, 450, "Validasi role\npetugas", COLORS["emerald_light"], COLORS["emerald"])
    b3 = box(0, 580, "Dashboard\noperasional", COLORS["emerald_light"], COLORS["emerald"])
    d = draw_diamond(draw, (340, 735), (390, 160), "Pilih pekerjaan")

    tasks = [
        (900, "Tambah / hapus\nbuku", "#E0F2FE", COLORS["cyan"], "buku + cover"),
        (1080, "Review\npeminjaman", COLORS["amber_light"], COLORS["amber"], "status + stok"),
        (1260, "Review\npengembalian", COLORS["emerald_light"], COLORS["emerald"], "status + denda"),
        (1440, "Cek user,\nrating, riwayat", COLORS["rose_light"], COLORS["rose"], "users + ratings"),
    ]
    for y, left, fill, outline, data in tasks:
        box(0, y, left, fill, outline)
        box(1, y, "Proses sesuai\naksi petugas", fill, outline)
        box(2, y, f"Update / baca\n{data}", fill, outline)
        draw_poly_arrow(draw, [(340, 815), (95, 815), (95, y), (105, y)], color=COLORS["line"], width=3)
        draw_arrow(draw, (595, y), (645, y), color=COLORS["line"], width=4)
        draw_arrow(draw, (1155, y), (1205, y), color=COLORS["line"], width=4)

    draw_arrow(draw, (340, 366), (900, 404))
    draw_arrow(draw, (900, 496), (340, 534))
    draw_arrow(draw, (340, 626), (340, 655))
    draw.text((690, 1650), "Petugas berbagi alur validasi dengan admin, tetapi fokusnya operasional harian.", font=font(25, True), fill=hex_to_rgb(COLORS["muted"]))

    return save(img, "05_activity_petugas.png")


def dfd_level0_diagram() -> Path:
    w, h = 1800, 1180
    img, draw = new_canvas(w, h)
    draw_title(draw, "DFD Level 0 - Context Diagram", "Batas sistem dan arus data utama Aurarevra", w)

    draw_external(draw, (80, 270, 370, 430), "USER /\nANGGOTA", COLORS["cyan_light"], COLORS["cyan"])
    draw_external(draw, (80, 730, 370, 890), "ADMIN", COLORS["blue_light"], COLORS["blue"])
    draw_external(draw, (1540, 500, 1730, 660), "PETUGAS", COLORS["emerald_light"], COLORS["emerald"])
    draw_process(draw, (960, 590), (500, 260), "P0\nSistem Perpustakaan\nDigital Aurarevra", fill="#FEFCE8", outline=COLORS["amber"], fnt_size=34)

    # Keep data-flow labels in side cards so arrows stay readable.
    draw_round_box(draw, (420, 250, 680, 390), "User -> Sistem", ["login, katalog, koleksi\npinjam/kembali, rating"], fill="#F0FDFA", outline=COLORS["cyan"], title_size=22, body_size=18)
    draw_round_box(draw, (420, 420, 680, 560), "Sistem -> User", ["status, struk, riwayat\ndenda, hasil rating"], fill="#F0FDFA", outline=COLORS["cyan"], title_size=22, body_size=18)
    draw_round_box(draw, (420, 690, 680, 830), "Admin -> Sistem", ["buku, keputusan sirkulasi\ndenda, rating"], fill="#EFF6FF", outline=COLORS["blue"], title_size=22, body_size=18)
    draw_round_box(draw, (420, 860, 680, 1000), "Sistem -> Admin", ["dashboard, user\nstatistik, laporan"], fill="#EFF6FF", outline=COLORS["blue"], title_size=22, body_size=18)
    draw_round_box(draw, (1240, 395, 1500, 535), "Petugas -> Sistem", ["validasi sirkulasi\nbuku, denda, rating"], fill="#ECFDF5", outline=COLORS["emerald"], title_size=22, body_size=18)
    draw_round_box(draw, (1240, 650, 1500, 790), "Sistem -> Petugas", ["tugas, user, riwayat\ndenda, rating"], fill="#ECFDF5", outline=COLORS["emerald"], title_size=22, body_size=18)

    draw_arrow(draw, (370, 350), (420, 350), color=COLORS["cyan"], width=4)
    draw_arrow(draw, (680, 350), (710, 510), color=COLORS["cyan"], width=4)
    draw_arrow(draw, (710, 560), (680, 500), color=COLORS["cyan"], width=4)
    draw_arrow(draw, (420, 500), (370, 390), color=COLORS["cyan"], width=4)

    draw_arrow(draw, (370, 810), (420, 760), color=COLORS["blue"], width=4)
    draw_arrow(draw, (680, 760), (710, 650), color=COLORS["blue"], width=4)
    draw_arrow(draw, (710, 620), (680, 930), color=COLORS["blue"], width=4)
    draw_arrow(draw, (420, 930), (370, 830), color=COLORS["blue"], width=4)

    draw_arrow(draw, (1540, 580), (1500, 470), color=COLORS["emerald"], width=4)
    draw_arrow(draw, (1240, 470), (1210, 540), color=COLORS["emerald"], width=4)
    draw_arrow(draw, (1210, 650), (1240, 720), color=COLORS["emerald"], width=4)
    draw_arrow(draw, (1500, 720), (1540, 600), color=COLORS["emerald"], width=4)

    draw_round_box(draw, (610, 1010, 1190, 1155), "Data internal", ["users, buku, peminjaman, koleksis, ratings, file storage"], fill="#F8FAFC", outline=COLORS["border"], title_size=24, body_size=21)
    return save(img, "06_dfd_level0.png")


def dfd_level1_diagram() -> Path:
    w, h = 2400, 1760
    img, draw = new_canvas(w, h)
    draw_title(draw, "DFD Level 1 - Detail Proses", "Pecahan proses utama di dalam Sistem Perpustakaan Digital Aurarevra", w)

    draw_external(draw, (220, 220, 500, 340), "USER", COLORS["cyan_light"], COLORS["cyan"])
    draw_external(draw, (620, 220, 900, 340), "ADMIN", COLORS["blue_light"], COLORS["blue"])
    draw_external(draw, (1020, 220, 1300, 340), "PETUGAS", COLORS["emerald_light"], COLORS["emerald"])
    draw_process(draw, (1510, 280), (560, 120), "Permintaan fitur sesuai role", "#FEFCE8", COLORS["amber"], fnt_size=26)

    draw_poly_arrow(draw, [(500, 280), (500, 375), (1230, 375), (1230, 300)], color=COLORS["cyan"], width=4)
    draw_poly_arrow(draw, [(900, 280), (900, 355), (1230, 355), (1230, 290)], color=COLORS["blue"], width=4)
    draw_arrow(draw, (1300, 280), (1230, 280), color=COLORS["emerald"], width=4)

    def proc_card(bbox: tuple[int, int, int, int], title: str, stores: str, fill: str, outline: str) -> None:
        x1, y1, x2, y2 = bbox
        draw.rounded_rectangle(bbox, radius=28, fill=hex_to_rgb(fill), outline=hex_to_rgb(outline), width=4)
        draw_centered_text(draw, (x1 + 14, y1 + 14, x2 - 14, y2 - 62), title, font(25, True), line_gap=4)
        tag = (x1 + 24, y2 - 52, x2 - 24, y2 - 14)
        draw.rounded_rectangle(tag, radius=14, fill=hex_to_rgb("#FFFFFF"), outline=hex_to_rgb(COLORS["border"]), width=2)
        draw_centered_text(draw, tag, f"Data store: {stores}", font(18, True), fill=COLORS["muted"], line_gap=2)

    cards = {
        "p1": (250, 520, 640, 700, "1.0 Autentikasi\n& Profil", "D1 users", COLORS["blue_light"], COLORS["blue"]),
        "p2": (760, 520, 1150, 700, "2.0 Katalog\n& Buku", "D2 buku, D6 storage", COLORS["emerald_light"], COLORS["emerald"]),
        "p7": (1480, 520, 1910, 700, "7.0 Dashboard,\nRiwayat, Laporan", "D1-D5", "#F1F5F9", COLORS["line"]),
        "p3": (250, 900, 640, 1080, "3.0 Koleksi\nPribadi", "D4 koleksis", COLORS["cyan_light"], COLORS["cyan"]),
        "p4": (760, 900, 1150, 1080, "4.0 Peminjaman\nBuku", "D2 buku, D3 peminjaman", COLORS["amber_light"], COLORS["amber"]),
        "p5": (1270, 900, 1660, 1080, "5.0 Pengembalian\n& Denda", "D2 buku, D3 peminjaman", COLORS["rose_light"], COLORS["rose"]),
        "p6": (1780, 900, 2170, 1080, "6.0 Rating\n& Ulasan", "D3 peminjaman, D5 ratings", "#FFF7ED", "#EA580C"),
    }
    for key, (x1, y1, x2, y2, title, stores, fill, outline) in cards.items():
        proc_card((x1, y1, x2, y2), title, stores, fill, outline)

    # Main data flows between processes.
    draw_arrow(draw, (1510, 340), (445, 520), "akses akun", COLORS["blue"], label_offset=(-50, -35), label_size=18)
    draw_arrow(draw, (1510, 340), (955, 520), "katalog", COLORS["emerald"], label_offset=(-10, -45), label_size=18)
    draw_arrow(draw, (1510, 340), (1695, 520), "laporan", COLORS["line"], label_offset=(80, 0), label_size=18)
    draw_arrow(draw, (640, 610), (760, 610), "role/session", COLORS["blue"], label_offset=(0, -45), label_size=18)
    draw_arrow(draw, (955, 700), (445, 900), "pilih buku", COLORS["cyan"], label_offset=(-40, -18), label_size=18)
    draw_arrow(draw, (955, 700), (955, 900), "cek stok", COLORS["amber"], label_offset=(70, 0), label_size=18)
    draw_arrow(draw, (1150, 990), (1270, 990), "status dipinjam", COLORS["amber"], label_offset=(0, -45), label_size=18)
    draw_arrow(draw, (1660, 990), (1780, 990), "selesai", "#EA580C", label_offset=(0, -45), label_size=18)
    draw_arrow(draw, (955, 900), (1480, 650), "status", COLORS["line"], label_offset=(-20, -25), label_size=18)
    draw_arrow(draw, (1465, 900), (1695, 700), "denda", COLORS["line"], label_offset=(40, 0), label_size=18)
    draw_arrow(draw, (1975, 900), (1695, 700), "ulasan", COLORS["line"], label_offset=(40, 0), label_size=18)

    stores = {
        "D1 USERS": (210, 1320, 520, 1420),
        "D2 BUKU": (560, 1320, 870, 1420),
        "D3 PEMINJAMAN": (910, 1320, 1260, 1420),
        "D4 KOLEKSIS": (1300, 1320, 1630, 1420),
        "D5 RATINGS": (1670, 1320, 1980, 1420),
        "D6 FILE STORAGE": (2020, 1320, 2310, 1420),
    }
    for label, bbox in stores.items():
        draw_data_store(draw, bbox, label)

    draw_round_box(
        draw,
        (470, 1500, 1930, 1665),
        "Catatan pembacaan DFD Level 1",
        [
            "Setiap proses menampilkan data store yang dibaca/ditulis. Denda aktif tersimpan pada D3 peminjaman melalui denda_per_hari, telat_hari, denda_total, dan status_denda."
        ],
        fill="#F8FAFC",
        outline=COLORS["border"],
        title_size=24,
        body_size=21,
    )

    return save(img, "07_dfd_level1.png")


def set_cell_shading(cell, fill: str) -> None:
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:fill"), fill.lstrip("#"))
    tc_pr.append(shd)


def set_cell_border(cell, color: str = "D9E2EC") -> None:
    tc = cell._tc
    tc_pr = tc.get_or_add_tcPr()
    borders = tc_pr.first_child_found_in("w:tcBorders")
    if borders is None:
        borders = OxmlElement("w:tcBorders")
        tc_pr.append(borders)
    for edge in ("top", "left", "bottom", "right"):
        tag = f"w:{edge}"
        element = borders.find(qn(tag))
        if element is None:
            element = OxmlElement(tag)
            borders.append(element)
        element.set(qn("w:val"), "single")
        element.set(qn("w:sz"), "6")
        element.set(qn("w:space"), "0")
        element.set(qn("w:color"), color)


def style_doc(doc: Document) -> None:
    section = doc.sections[0]
    section.page_width = Inches(8.5)
    section.page_height = Inches(11)
    section.top_margin = Inches(1)
    section.bottom_margin = Inches(1)
    section.left_margin = Inches(1)
    section.right_margin = Inches(1)

    styles = doc.styles
    normal = styles["Normal"]
    normal.font.name = "Calibri"
    normal._element.rPr.rFonts.set(qn("w:eastAsia"), "Calibri")
    normal.font.size = Pt(11)
    normal.paragraph_format.space_after = Pt(6)
    normal.paragraph_format.line_spacing = 1.25

    for name, size, color, before, after in [
        ("Title", 24, "0F172A", 0, 8),
        ("Heading 1", 16, "2E74B5", 18, 10),
        ("Heading 2", 13, "2E74B5", 14, 7),
        ("Heading 3", 12, "1F4D78", 10, 5),
    ]:
        style = styles[name]
        style.font.name = "Calibri"
        style._element.rPr.rFonts.set(qn("w:eastAsia"), "Calibri")
        style.font.size = Pt(size)
        style.font.color.rgb = RGBColor.from_string(color)
        style.font.bold = True if name != "Title" else False
        style.paragraph_format.space_before = Pt(before)
        style.paragraph_format.space_after = Pt(after)


def add_caption(doc: Document, text: str) -> None:
    p = doc.add_paragraph(text)
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.runs[0].italic = True
    p.runs[0].font.color.rgb = RGBColor(71, 85, 105)
    p.runs[0].font.size = Pt(9)


def add_bullet(doc: Document, text: str) -> None:
    p = doc.add_paragraph(style="List Bullet")
    p.paragraph_format.left_indent = Inches(0.375)
    p.paragraph_format.first_line_indent = Inches(-0.188)
    p.paragraph_format.space_after = Pt(4)
    run = p.add_run(text)
    run.font.size = Pt(10.5)


def build_docx(paths: list[Path]) -> Path:
    doc = Document()
    style_doc(doc)

    title = doc.add_paragraph()
    title.style = doc.styles["Title"]
    title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = title.add_run("Diagram Sistem Perpustakaan Digital Aurarevra")
    run.font.size = Pt(24)
    run.font.color.rgb = RGBColor(15, 23, 42)

    subtitle = doc.add_paragraph()
    subtitle.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = subtitle.add_run("ERD, Use Case, Activity Diagram, DFD Level 0, dan DFD Level 1")
    r.font.size = Pt(12)
    r.font.color.rgb = RGBColor(71, 85, 105)

    doc.add_paragraph(
        "Dokumen ini disusun mengikuti project Laravel Aurarevra di "
        "C:\\xampp\\htdocs\\Perpustakaan_Digital. Diagram dibuat dari route, controller, model, migration, "
        "dan skema MySQL db_perpustakaan yang tersedia di project."
    )

    doc.add_heading("Ringkasan Scope", level=1)
    for item in [
        "Aktor utama: Guest, User, Admin, dan Petugas.",
        "Role admin, petugas, dan user berada pada kolom users.role.",
        "Alur utama aplikasi: autentikasi, katalog buku, koleksi pribadi, peminjaman, pengembalian, denda, rating, dashboard, dan riwayat.",
        "Denda operasional dihitung di tabel peminjaman melalui denda_per_hari, telat_hari, denda_total, dan status_denda.",
        "Tabel sistem Laravel seperti cache, jobs, sessions, dan password_reset_tokens tidak dimasukkan ke ERD utama karena bukan proses bisnis perpustakaan.",
    ]:
        add_bullet(doc, item)

    doc.add_heading("Struktur Data Utama", level=1)
    table = doc.add_table(rows=1, cols=3)
    table.autofit = False
    widths = [Inches(1.45), Inches(2.15), Inches(2.9)]
    for i, width in enumerate(widths):
        table.columns[i].width = width
    hdr = table.rows[0].cells
    for i, text in enumerate(["Tabel", "Fungsi", "Relasi penting"]):
        hdr[i].text = text
        set_cell_shading(hdr[i], "E8EEF5")
        set_cell_border(hdr[i])
    rows = [
        ("users", "Akun dan role login", "1 user memiliki banyak peminjaman, koleksi, dan rating. Admin/petugas pemroses tercatat lewat admin_id."),
        ("buku", "Master katalog dan stok", "1 buku memiliki banyak peminjaman dan rating."),
        ("peminjaman", "Transaksi pinjam, kembali, dan denda", "Menghubungkan user, buku, dan admin/petugas yang memproses."),
        ("koleksis", "Koleksi pribadi user", "Menyimpan salinan info buku pilihan user, terhubung ke users."),
        ("ratings", "Rating dan review buku", "User memberi rating ke buku setelah pengembalian diterima."),
        ("denda", "Tabel tambahan di DB/model", "Ada di database, tetapi alur aktif halaman denda memakai kolom denda pada peminjaman."),
    ]
    for row in rows:
        cells = table.add_row().cells
        for i, text in enumerate(row):
            cells[i].text = text
            set_cell_border(cells[i])
    doc.add_paragraph()

    diagram_sections = [
        ("ERD", paths[0], "Gambar 1. ERD utama Aurarevra."),
        ("Use Case Diagram Digital Library", paths[1], "Gambar 2. Use case diagram aktor dan fitur sistem."),
        ("Activity Diagram User", paths[2], "Gambar 3. Aktivitas user dari login sampai rating."),
        ("Activity Diagram Admin", paths[3], "Gambar 4. Aktivitas admin dalam pengelolaan sistem."),
        ("Activity Diagram Petugas", paths[4], "Gambar 5. Aktivitas petugas dalam operasional perpustakaan."),
        ("DFD Level 0", paths[5], "Gambar 6. Context diagram DFD Level 0."),
        ("DFD Level 1", paths[6], "Gambar 7. Detail proses dan data store DFD Level 1."),
    ]

    for idx, (heading, image_path, caption) in enumerate(diagram_sections, start=1):
        doc.add_page_break()
        doc.add_heading(heading, level=1)
        if heading == "ERD":
            doc.add_paragraph("ERD berikut memakai tabel bisnis utama yang dipakai controller dan model aplikasi.")
        elif heading.startswith("Activity"):
            doc.add_paragraph("Diagram aktivitas ini menunjukkan perpindahan aksi antar aktor, sistem, dan data.")
        elif heading.startswith("DFD"):
            doc.add_paragraph("DFD menunjukkan arus data, bukan urutan klik layar.")
        else:
            doc.add_paragraph("Use case diagram merangkum hubungan aktor dengan fitur digital library Aurarevra.")
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.add_run().add_picture(str(image_path), width=Inches(6.45))
        add_caption(doc, caption)

    doc.add_page_break()
    doc.add_heading("Catatan Implementasi", level=1)
    notes = [
        "Seeder admin memakai admin@aurarevra.com, sedangkan petugas@aurarevra.com tersedia pada PetugasSeeder.",
        "Route admin dan petugas memiliki banyak proses yang sama untuk peminjaman, pengembalian, denda, buku, dan rating.",
        "Kolom foto pada users ada di migration pending, jadi ERD tetap menandainya sebagai atribut nullable yang disiapkan project.",
        "Database MySQL masih menyimpan tabel rating lama selain ratings. Diagram utama memakai ratings karena model Rating dan controller aktif memakai tabel tersebut.",
    ]
    for item in notes:
        add_bullet(doc, item)

    OUT_DIR.mkdir(parents=True, exist_ok=True)
    doc.save(DOCX_WORKSPACE)
    DOCS_DIR.mkdir(parents=True, exist_ok=True)
    shutil.copy2(DOCX_WORKSPACE, DOCX_DOCUMENTS)
    return DOCX_WORKSPACE


def main() -> None:
    paths = [
        erd_diagram(),
        usecase_diagram(),
        activity_user_diagram(),
        activity_admin_diagram(),
        activity_petugas_diagram(),
        dfd_level0_diagram(),
        dfd_level1_diagram(),
    ]
    docx = build_docx(paths)
    print(f"created={docx}")
    print(f"copied={DOCX_DOCUMENTS}")
    for path in paths:
        print(f"diagram={path}")


if __name__ == "__main__":
    main()
