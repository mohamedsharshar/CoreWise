#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Business Model Canvas (BMC) PDF Generator for Corewise
"""

from reportlab.lib.pagesizes import A4, landscape
from reportlab.lib import colors
from reportlab.lib.units import cm, mm
from reportlab.platypus import (SimpleDocTemplate, Table, TableStyle, 
                                 Paragraph, Spacer, HRFlowable, PageBreak)
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.enums import TA_CENTER, TA_LEFT, TA_RIGHT
import os

# --- Color Palette ---
PRIMARY      = colors.HexColor("#00838f")
PRIMARY_DARK = colors.HexColor("#005f6b")
SECONDARY    = colors.HexColor("#0097a7")
ACCENT       = colors.HexColor("#e0f7fa")
LIGHT_GRAY   = colors.HexColor("#f5f7fa")
MED_GRAY     = colors.HexColor("#e0e6ef")
DARK_TEXT    = colors.HexColor("#1a2340")
MUTED_TEXT   = colors.HexColor("#546e7a")
WHITE        = colors.white

CELL_COLORS = {
    "partners":      colors.HexColor("#e8f5e9"),
    "activities":    colors.HexColor("#e3f2fd"),
    "resources":     colors.HexColor("#fce4ec"),
    "value":         colors.HexColor("#fff9c4"),
    "relationships": colors.HexColor("#f3e5f5"),
    "channels":      colors.HexColor("#e0f2f1"),
    "segments":      colors.HexColor("#fff3e0"),
    "cost":          colors.HexColor("#fbe9e7"),
    "revenue":       colors.HexColor("#e8f5e9"),
}

HEADER_COLORS = {
    "partners":      colors.HexColor("#388e3c"),
    "activities":    colors.HexColor("#1565c0"),
    "resources":     colors.HexColor("#c62828"),
    "value":         colors.HexColor("#f9a825"),
    "relationships": colors.HexColor("#6a1b9a"),
    "channels":      colors.HexColor("#00695c"),
    "segments":      colors.HexColor("#e65100"),
    "cost":          colors.HexColor("#bf360c"),
    "revenue":       colors.HexColor("#1b5e20"),
}

OUTPUT_PATH = os.path.join(os.path.dirname(os.path.abspath(__file__)), "Corewise_BMC.pdf")

PAGE = landscape(A4)
W, H = PAGE

# ─── Styles ───────────────────────────────────────────────

def ms(name, font="Helvetica", size=10, color=DARK_TEXT,
       align=TA_LEFT, bold=False, leading=None):
    fn = "Helvetica-Bold" if bold else font
    return ParagraphStyle(name=name, fontName=fn, fontSize=size,
                          textColor=color, alignment=align,
                          leading=leading or (size * 1.4), spaceAfter=1)

title_s   = ms("Title",   size=26, color=WHITE,       align=TA_CENTER, bold=True,  leading=32)
sub_s     = ms("Sub",     size=13, color=colors.HexColor("#b2ebf2"), align=TA_CENTER, leading=18)
tag_s     = ms("Tag",     size=10, color=colors.HexColor("#80deea"), align=TA_CENTER)
chdr_s    = ms("CellHdr", size=9,  color=WHITE,       bold=True,  align=TA_CENTER, leading=13)
cbody_s   = ms("CellBdy", size=7.5, color=DARK_TEXT,  leading=11)
footer_s  = ms("Footer",  size=8,  color=MUTED_TEXT,  align=TA_CENTER)
sec_s     = ms("Sec",     size=14, color=PRIMARY_DARK, bold=True,  leading=20)
intro_s   = ms("Intro",   size=10, color=MUTED_TEXT,  leading=15)

def bp(text):
    return Paragraph(f"<bullet>*</bullet>  {text}", cbody_s)

# ─── BMC Data ─────────────────────────────────────────────

DATA = {
    "partners": {
        "title": "Key Partners",
        "ar": "الشركاء الرئيسيون",
        "items": [
            "Cloud: Hetzner, DigitalOcean, Laravel Cloud",
            "AI/LLM: Groq (Llama 3.3 70B), OpenRouter, DeepSeek",
            "Automation: n8n workflow engine",
            "Payments: Stripe (global), Paymob (MENA)",
            "ML Services: Hugging Face (RAG + OCR Spaces)",
            "CDN & Security: Cloudflare",
            "Email: Mailgun / Gmail SMTP",
            "Open Source: Laravel, Livewire, Alpine.js",
            "MENA Compliance Consultants",
        ],
    },
    "activities": {
        "title": "Key Activities",
        "ar": "الانشطة الرئيسية",
        "items": [
            "SaaS platform dev & maintenance (Laravel 12)",
            "AI-powered resume analysis (ATS pipeline)",
            "Multi-country payroll tax computation",
            "Real-time: WebSocket (Reverb), live chat",
            "OCR document processing & RAG chatbot",
            "n8n workflow automation (7 scenarios)",
            "Multi-company tenant isolation & security",
            "Customer onboarding & technical support",
            "SEO-optimized marketing & public career portal",
        ],
    },
    "resources": {
        "title": "Key Resources",
        "ar": "الموارد الرئيسية",
        "items": [
            "Proprietary codebase (MIT, fully owned)",
            "60+ DB tables / 51 Eloquent models",
            "AI models & RAG knowledge base",
            "n8n automation workflows (8 JSON configs)",
            "Multi-language translations (AR/EN/FR)",
            "Developer expertise (PHP 8.3, ML, DevOps)",
            "Brand identity & Corewise domain",
            "Auto-scalable cloud infrastructure",
            "Documentation & RESTful API specs",
        ],
    },
    "value": {
        "title": "Value Proposition",
        "ar": "القيمة المقدمة",
        "items": [
            "ALL-IN-ONE: HR, Payroll, ATS, Chat, Tasks, Docs",
            "MENA-FIRST: Arabic RTL UI + 7-country payroll",
            "70-79% cost savings vs ZenHR / Bayzat / Darwinbox",
            "Open-source & self-hostable: full data ownership",
            "AI-powered: resume scoring, RAG chatbot, reports",
            "Real-time: live attendance, chat, push notifications",
            "GPS geo-fenced attendance with auto OT calculation",
            "Unlimited customization: no vendor lock-in",
            "Multi-company, multi-language, multi-currency",
            "14-day free trial; $12 to $450/month scaling",
        ],
    },
    "relationships": {
        "title": "Customer Relationships",
        "ar": "علاقات العملاء",
        "items": [
            "14-day free trial + self-service onboarding",
            "AI chatbot (HR assistant 24/7 AR & EN)",
            "In-app notifications & real-time chat support",
            "Email support + priority for Professional tier",
            "Dedicated account manager (Enterprise)",
            "Comprehensive Arabic documentation & guides",
            "Community-driven open-source contributions",
            "Regular feature updates via changelog",
        ],
    },
    "channels": {
        "title": "Channels",
        "ar": "قنوات التوزيع",
        "items": [
            "Public website & SEO landing pages",
            "Direct B2B sales (LinkedIn, MENA networks)",
            "Public careers portal (organic traffic)",
            "GitHub open-source community",
            "Arabic-language social media & tech groups",
            "Partner referral network (IT consultants)",
            "Trade shows & startup events in MENA",
            "API integrations & developer ecosystem",
        ],
    },
    "segments": {
        "title": "Customer Segments",
        "ar": "شرائح العملاء",
        "items": [
            "SMEs in MENA: 10-500 employees (primary)",
            "Tech startups needing flexible HR stack",
            "Multi-branch companies (multi-company mgmt)",
            "Companies with in-house dev teams (self-hosted)",
            "HR departments needing Arabic-first, RTL UI",
            "Enterprises seeking open-source HR alternatives",
            "Recruitment agencies using ATS + AI scoring",
            "Education & healthcare institutions",
        ],
    },
    "cost": {
        "title": "Cost Structure",
        "ar": "هيكل التكاليف",
        "items": [
            "Cloud infra (Hetzner / DO / Laravel Cloud)",
            "AI & LLM API costs (OpenRouter, Groq)",
            "n8n Cloud subscription (automation workflows)",
            "Hugging Face Pro (RAG + OCR always-on spaces)",
            "Cloudflare Pro (CDN, WAF, DDoS protection)",
            "Email delivery (Mailgun / Amazon SES)",
            "Software development & DevOps salaries",
            "Customer support & onboarding costs",
            "Marketing & SEO content creation",
            "Cost model: mostly variable (scales with usage)",
        ],
    },
    "revenue": {
        "title": "Revenue Streams",
        "ar": "مصادر الايرادات",
        "items": [
            "SaaS Subscription (per-employee pricing)",
            "Starter: ~$12/mo  (1-50 employees, VPS)",
            "Growth:  ~$55/mo  (50-200 employees)",
            "Professional: ~$120/mo (100-500, managed)",
            "Enterprise: ~$350-450/mo (500+, dedicated SLA)",
            "One-time setup & customization services",
            "White-label licensing for IT resellers",
            "Premium support packages & SLA agreements",
            "Training & certification programs",
            "Stripe 2.9% + 30c per transaction",
        ],
    },
}

# ─── Build single cell ────────────────────────────────────

def cell(key, col_w):
    d = DATA[key]
    hc = HEADER_COLORS[key]
    bc = CELL_COLORS[key]

    # Header row
    hdr = Table([[
        Paragraph(f"<b>{d['title']}</b>", chdr_s),
        Paragraph(f"<i>{d['ar']}</i>",
                  ms("ArHdr", size=7, color=colors.HexColor("#ffffffbb"), align=TA_RIGHT)),
    ]], colWidths=["65%", "35%"])
    hdr.setStyle(TableStyle([
        ("BACKGROUND",   (0,0), (-1,-1), hc),
        ("ROWPADDING",   (0,0), (-1,-1), 4),
        ("VALIGN",       (0,0), (-1,-1), "MIDDLE"),
        ("LEFTPADDING",  (0,0), (-1,-1), 6),
        ("RIGHTPADDING", (0,0), (-1,-1), 6),
    ]))

    # Body
    item_rows = [[bp(it)] for it in d["items"]]
    body = Table(item_rows, colWidths=[col_w])
    body.setStyle(TableStyle([
        ("BACKGROUND",   (0,0), (-1,-1), bc),
        ("ROWPADDING",   (0,0), (-1,-1), 3),
        ("LEFTPADDING",  (0,0), (-1,-1), 7),
        ("RIGHTPADDING", (0,0), (-1,-1), 5),
        ("VALIGN",       (0,0), (-1,-1), "TOP"),
    ]))

    wrapper = Table([[hdr], [body]], colWidths=[col_w])
    wrapper.setStyle(TableStyle([
        ("ROWPADDING",   (0,0), (-1,-1), 0),
        ("LEFTPADDING",  (0,0), (-1,-1), 0),
        ("RIGHTPADDING", (0,0), (-1,-1), 0),
        ("TOPPADDING",   (0,0), (-1,-1), 0),
        ("BOTTOMPADDING",(0,0), (-1,-1), 0),
    ]))
    return wrapper

# ─── Cover Page ───────────────────────────────────────────

def cover():
    story = []
    AW = W - 4*cm

    # Banner
    banner = Table([[Paragraph("<b>Corewise</b>", title_s)]], colWidths=[AW])
    banner.setStyle(TableStyle([
        ("BACKGROUND",  (0,0), (-1,-1), PRIMARY_DARK),
        ("ROWPADDING",  (0,0), (-1,-1), 28),
        ("VALIGN",      (0,0), (-1,-1), "MIDDLE"),
    ]))
    story.append(banner)
    story.append(Spacer(1, 0.3*cm))

    # Sub
    sub = Table([[Paragraph(
        "Integrated Company Management System for the MENA Region",
        sub_s)]], colWidths=[AW])
    sub.setStyle(TableStyle([
        ("BACKGROUND", (0,0), (-1,-1), PRIMARY),
        ("ROWPADDING", (0,0), (-1,-1), 10),
    ]))
    story.append(sub)
    story.append(Spacer(1, 0.2*cm))

    # Tags
    tags = Table([[Paragraph(
        "Multi-Company  .  Multi-Country Payroll  .  AI-Powered  .  Real-Time  .  Open-Source",
        tag_s)]], colWidths=[AW])
    tags.setStyle(TableStyle([
        ("BACKGROUND", (0,0), (-1,-1), SECONDARY),
        ("ROWPADDING", (0,0), (-1,-1), 6),
    ]))
    story.append(tags)
    story.append(Spacer(1, 0.4*cm))

    # Stats
    stats = [
        ("14+", "Core Modules"), ("60+", "DB Tables"),
        ("7",   "MENA Countries"), ("5",  "User Roles"),
        ("3",   "AI Services"),   ("7",  "n8n Workflows"),
    ]
    stat_cells = []
    for num, lbl in stats:
        t = Table([
            [Paragraph(f"<b>{num}</b>", ms("N", size=20, color=PRIMARY_DARK, bold=True, align=TA_CENTER))],
            [Paragraph(lbl,            ms("L", size=8,  color=MUTED_TEXT,   align=TA_CENTER))],
        ])
        stat_cells.append(t)
    stats_tbl = Table([stat_cells], colWidths=[AW/6]*6)
    stats_tbl.setStyle(TableStyle([
        ("BACKGROUND", (0,0), (-1,-1), LIGHT_GRAY),
        ("ROWPADDING", (0,0), (-1,-1), 8),
        ("GRID",       (0,0), (-1,-1), 0.5, MED_GRAY),
        ("VALIGN",     (0,0), (-1,-1), "MIDDLE"),
    ]))
    story.append(stats_tbl)
    story.append(Spacer(1, 0.4*cm))

    story.append(Paragraph("Business Model Canvas",
        ms("BMC", size=18, color=PRIMARY_DARK, bold=True, align=TA_CENTER, leading=24)))
    story.append(Spacer(1, 0.1*cm))
    story.append(Paragraph(
        "Strategic overview of Corewise's business model — how we create, deliver, and capture "
        "value for companies across the MENA region.",
        ms("BI", size=9.5, color=MUTED_TEXT, align=TA_CENTER, leading=14)))
    story.append(Spacer(1, 0.3*cm))
    story.append(HRFlowable(width="100%", thickness=1.5, color=PRIMARY, spaceAfter=8))

    meta = [
        ["Prepared by:", "Mohamed SharShar — Lead Developer & Product Owner"],
        ["Version:",     "1.0  |  July 2026"],
        ["License:",     "MIT — Open Source"],
        ["Contact:",     "CoreWise@gmail.com"],
    ]
    meta_tbl = Table(meta, colWidths=[3.5*cm, AW - 3.5*cm])
    meta_tbl.setStyle(TableStyle([
        ("FONTNAME",    (0,0), (0,-1), "Helvetica-Bold"),
        ("FONTNAME",    (1,0), (1,-1), "Helvetica"),
        ("FONTSIZE",    (0,0), (-1,-1), 9),
        ("TEXTCOLOR",   (0,0), (0,-1), PRIMARY_DARK),
        ("TEXTCOLOR",   (1,0), (1,-1), DARK_TEXT),
        ("ROWPADDING",  (0,0), (-1,-1), 5),
        ("LEFTPADDING", (0,0), (-1,-1), 6),
        ("LINEBELOW",   (0,0), (-1,-2), 0.3, MED_GRAY),
        ("BACKGROUND",  (0,0), (-1,-1), LIGHT_GRAY),
    ]))
    story.append(meta_tbl)
    return story

# ─── BMC Grid ─────────────────────────────────────────────

def bmc_grid():
    story = []
    AW = W - 4*cm

    story.append(Paragraph("Business Model Canvas",
        ms("GT", size=16, color=PRIMARY_DARK, bold=True, align=TA_CENTER, leading=22)))
    story.append(Spacer(1, 0.2*cm))

    c1, c2, c3, c4, c5 = (AW*0.19, AW*0.19, AW*0.22, AW*0.19, AW*0.21)
    r1, r2, r3 = 7.2*cm, 7.2*cm, 5.5*cm

    kp = cell("partners",      c1)
    ka = cell("activities",    c2)
    vp = cell("value",         c3)
    cr = cell("relationships", c4)
    cs = cell("segments",      c5)
    kr = cell("resources",     c2)
    ch = cell("channels",      c4)
    co = cell("cost",          c1+c2)
    rv = cell("revenue",       c3+c4+c5)

    grid = [
        [kp, ka, vp, cr, cs],
        [kp, kr, vp, ch, cs],
        [co, co, rv, rv, rv],
    ]

    tbl = Table(grid, colWidths=[c1, c2, c3, c4, c5], rowHeights=[r1, r2, r3])
    tbl.setStyle(TableStyle([
        ("SPAN",         (0,0), (0,1)),
        ("SPAN",         (2,0), (2,1)),
        ("SPAN",         (4,0), (4,1)),
        ("SPAN",         (0,2), (1,2)),
        ("SPAN",         (2,2), (4,2)),
        ("VALIGN",       (0,0), (-1,-1), "TOP"),
        ("LEFTPADDING",  (0,0), (-1,-1), 0),
        ("RIGHTPADDING", (0,0), (-1,-1), 0),
        ("TOPPADDING",   (0,0), (-1,-1), 0),
        ("BOTTOMPADDING",(0,0), (-1,-1), 0),
        ("GRID",         (0,0), (-1,-1), 1.5, WHITE),
        ("BOX",          (0,0), (-1,-1), 2,   PRIMARY_DARK),
    ]))
    story.append(tbl)
    return story

# ─── Detail Page ──────────────────────────────────────────

def detail_page():
    story = []
    AW = W - 4*cm

    story.append(Paragraph("BMC Deep-Dive: Block Details", sec_s))
    story.append(Spacer(1, 0.15*cm))
    story.append(Paragraph(
        "Detailed breakdown of each Business Model Canvas block for Corewise.",
        intro_s))
    story.append(Spacer(1, 0.2*cm))
    story.append(HRFlowable(width="100%", thickness=1, color=MED_GRAY, spaceAfter=8))

    half = AW / 2 - 0.15*cm

    def detail_cell(key, width):
        d = DATA[key]
        hc = HEADER_COLORS[key]
        bc = CELL_COLORS[key]
        rows = [[Paragraph(
            f"<b>{d['title']}</b>  <font color='#ffffff88'><i>/ {d['ar']}</i></font>",
            ms("DH", size=9.5, color=WHITE, bold=True))]]
        for it in d["items"]:
            rows.append([bp(it)])
        t = Table(rows, colWidths=[width])
        t.setStyle(TableStyle([
            ("BACKGROUND",   (0,0), (-1,0),  hc),
            ("BACKGROUND",   (0,1), (-1,-1), bc),
            ("ROWPADDING",   (0,0), (-1,-1), 5),
            ("LEFTPADDING",  (0,0), (-1,-1), 8),
            ("RIGHTPADDING", (0,0), (-1,-1), 6),
            ("VALIGN",       (0,0), (-1,-1), "TOP"),
            ("BOX",          (0,0), (-1,-1), 1, MED_GRAY),
        ]))
        return t

    pairs = [
        ("partners",      "activities"),
        ("resources",     "value"),
        ("relationships", "channels"),
        ("segments",      "cost"),
    ]
    for lk, rk in pairs:
        row = Table([[detail_cell(lk, half), detail_cell(rk, half)]],
                    colWidths=[half + 0.15*cm, half + 0.15*cm])
        row.setStyle(TableStyle([
            ("LEFTPADDING",  (0,0), (-1,-1), 0),
            ("RIGHTPADDING", (0,0), (-1,-1), 0),
            ("VALIGN",       (0,0), (-1,-1), "TOP"),
        ]))
        story.append(row)
        story.append(Spacer(1, 0.3*cm))

    # Revenue alone full width
    story.append(detail_cell("revenue", AW))
    return story

# ─── Summary Page ─────────────────────────────────────────

def summary_page():
    story = []
    AW = W - 4*cm

    story.append(Paragraph("Competitive Advantages & Strategic Highlights", sec_s))
    story.append(Spacer(1, 0.15*cm))
    story.append(HRFlowable(width="100%", thickness=1, color=MED_GRAY, spaceAfter=8))

    half = AW / 2 - 0.15*cm

    advantages = [
        ("Open-Source & Full Ownership",
         "MIT-licensed codebase — no vendor lock-in, no per-seat royalties. "
         "Companies own 100% of their data and can self-host on any infrastructure."),
        ("MENA-First Design",
         "Complete Arabic RTL interface, 7-country payroll compliance "
         "(Egypt, KSA, UAE, Kuwait, Qatar, Bahrain, Oman), multi-currency (EGP, SAR, AED, USD)."),
        ("AI-Embedded Workflows",
         "LLM-powered resume scoring (Llama 3.3 70B via Groq), RAG HR chatbot "
         "(FAISS + Sentence Transformers), OCR document extraction (PyMuPDF), "
         "smart attendance reports (n8n + LLM)."),
        ("70-79% Cost Savings",
         "vs ZenHR ($3-8/emp), Bayzat ($4-10/emp), Darwinbox ($5-12/emp). "
         "For 100 employees over 3 years: save $12K-$46K."),
        ("Real-Time Everything",
         "Laravel Reverb WebSocket for live chat, instant notifications, live attendance board — "
         "all without third-party services like Pusher."),
        ("Enterprise-Grade Security",
         "Bcrypt (12 rounds), CSRF, XSS sanitization, rate limiting, SQL-injection prevention "
         "via Eloquent ORM, company-level data isolation, hidden admin portal, full audit logs."),
        ("Unlimited Customization",
         "All 51 models, 32 controllers, 100+ routes, 67 migrations are accessible. "
         "Add fields, change workflows, integrate any ERP — zero restrictions."),
        ("Scalable Pricing",
         "From $12/month (startup VPS) to $450+/month (managed enterprise cloud) — "
         "grows with the client, never forces a platform migration."),
    ]

    def adv_cell(title, desc, width):
        t = Table([
            [Paragraph(f"<b>{title}</b>",
                       ms("AT", size=9.5, color=PRIMARY_DARK, bold=True, leading=14))],
            [Paragraph(desc,
                       ms("AD", size=8.5, color=MUTED_TEXT, leading=13))],
        ], colWidths=[width])
        t.setStyle(TableStyle([
            ("BACKGROUND",   (0,0), (-1,-1), LIGHT_GRAY),
            ("BOX",          (0,0), (-1,-1), 0.5, MED_GRAY),
            ("ROWPADDING",   (0,0), (-1,-1), 8),
            ("LEFTPADDING",  (0,0), (-1,-1), 10),
            ("RIGHTPADDING", (0,0), (-1,-1), 8),
            ("VALIGN",       (0,0), (-1,-1), "TOP"),
        ]))
        return t

    i = 0
    while i < len(advantages):
        lt, ld = advantages[i]
        lc = adv_cell(lt, ld, half)

        if i + 1 < len(advantages):
            rt, rd = advantages[i + 1]
            rc = adv_cell(rt, rd, half)
            row = Table([[lc, rc]], colWidths=[half + 0.15*cm, half + 0.15*cm])
        else:
            row = Table([[lc]], colWidths=[AW])

        row.setStyle(TableStyle([
            ("LEFTPADDING",  (0,0), (-1,-1), 0),
            ("RIGHTPADDING", (0,0), (-1,-1), 0),
            ("VALIGN",       (0,0), (-1,-1), "TOP"),
        ]))
        story.append(row)
        story.append(Spacer(1, 0.2*cm))
        i += 2

    story.append(Spacer(1, 0.3*cm))
    story.append(HRFlowable(width="100%", thickness=1.5, color=PRIMARY, spaceAfter=8))
    story.append(Paragraph(
        "Corewise -- Intelligent Company Management  .  Built for the MENA Region  .  CoreWise@gmail.com",
        footer_s))
    return story

# ─── Footer on pages ──────────────────────────────────────

def on_page(canvas, doc):
    canvas.saveState()
    canvas.setFillColor(MUTED_TEXT)
    canvas.setFont("Helvetica", 8)
    canvas.drawCentredString(
        W / 2, 12*mm,
        f"Corewise -- Business Model Canvas  |  2026 Mohamed SharShar  |  Page {doc.page}"
    )
    canvas.restoreState()

# ─── Build PDF ────────────────────────────────────────────

def build():
    doc = SimpleDocTemplate(
        OUTPUT_PATH,
        pagesize=PAGE,
        leftMargin=2*cm, rightMargin=2*cm,
        topMargin=1.5*cm, bottomMargin=1.8*cm,
        title="Corewise Business Model Canvas",
        author="Mohamed SharShar",
        subject="BMC -- Corewise HRMS",
    )
    story = (
        cover() +
        [PageBreak()] +
        bmc_grid() +
        [PageBreak()] +
        detail_page() +
        [PageBreak()] +
        summary_page()
    )
    doc.build(story, onFirstPage=on_page, onLaterPages=on_page)
    print(f"PDF saved to: {OUTPUT_PATH}")

if __name__ == "__main__":
    build()
