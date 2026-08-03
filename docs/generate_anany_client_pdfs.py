from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import cm
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import Paragraph, SimpleDocTemplate, Spacer
from bidi.algorithm import get_display
import arabic_reshaper
from pathlib import Path


BASE_DIR = Path(__file__).resolve().parent
AR_OUTPUT = BASE_DIR / "Anany-Website-Project-Description-AR.pdf"
EN_OUTPUT = BASE_DIR / "Anany-Website-Project-Description-EN.pdf"


def register_fonts() -> None:
    windows_font = Path(r"C:\Windows\Fonts\arial.ttf")
    windows_font_bold = Path(r"C:\Windows\Fonts\arialbd.ttf")
    if not windows_font.exists() or not windows_font_bold.exists():
        raise FileNotFoundError("Arial font files not found in C:\\Windows\\Fonts")

    pdfmetrics.registerFont(TTFont("Arial", str(windows_font)))
    pdfmetrics.registerFont(TTFont("Arial-Bold", str(windows_font_bold)))


def ar(text: str) -> str:
    reshaped = arabic_reshaper.reshape(text)
    return get_display(reshaped)


def build_arabic_pdf() -> None:
    doc = SimpleDocTemplate(
        str(AR_OUTPUT),
        pagesize=A4,
        rightMargin=2.2 * cm,
        leftMargin=2.2 * cm,
        topMargin=2.0 * cm,
        bottomMargin=2.0 * cm,
        title="وصف مشروع موقع عناني",
        author="مكتب عناني للتدقيق والمراجعة",
    )

    styles = getSampleStyleSheet()
    title_style = ParagraphStyle(
        "ArTitle",
        parent=styles["Title"],
        fontName="Arial-Bold",
        fontSize=19,
        leading=28,
        alignment=2,
    )
    heading_style = ParagraphStyle(
        "ArHeading",
        parent=styles["Heading2"],
        fontName="Arial-Bold",
        fontSize=14,
        leading=22,
        alignment=2,
    )
    body_style = ParagraphStyle(
        "ArBody",
        parent=styles["BodyText"],
        fontName="Arial",
        fontSize=11.5,
        leading=20,
        alignment=2,
    )

    story = [
        Paragraph(ar("وصف مشروع موقع عناني"), title_style),
        Spacer(1, 8),
        Paragraph(ar("مستند تقديم رسمي للعميل"), body_style),
        Spacer(1, 18),
        Paragraph(ar("ملخص المشروع"), heading_style),
        Paragraph(
            ar(
                "تم تنفيذ موقع anany.eg كمنصة تعريفية وخدمية متكاملة لمكتب عناني للتدقيق والمراجعة، "
                "مع تصميم احترافي متوافق مع الهواتف والأجهزة المكتبية، ودعم اللغتين العربية والإنجليزية."
            ),
            body_style,
        ),
        Spacer(1, 12),
        Paragraph(ar("إجمالي الصفحات الأساسية"), heading_style),
        Paragraph(
            ar(
                "إجمالي الصفحات العامة المنفذة: حوالي 22 صفحة أساسية (باستثناء صفحات الإدارة الداخلية)."
            ),
            body_style,
        ),
        Spacer(1, 12),
        Paragraph(ar("تفصيل الصفحات والمحتوى"), heading_style),
    ]

    items_ar = [
        "الرئيسية: تعريف بالمكتب، الرسالة، القيم، نظرة عامة على الخدمات، القطاعات، فرص استثمارية، ونموذج تواصل مباشر.",
        "من نحن: عرض هوية المكتب، الخبرات، الرؤية المهنية، ومنهجية العمل.",
        "الخدمات الرئيسية: التدقيق والمراجعة، الضرائب، تأسيس الشركات وإعادة الهيكلة، الاستشارات المالية، التحكيم والخدمات القانونية، التدريب وشهادات ISO.",
        "صفحات ISO المتخصصة (8 صفحات): الجودة، البيئة والطاقة، الصحة والسلامة، الغذاء والزراعة، الأمن السيبراني، الابتكار والتحول الرقمي، معايير الذكاء الاصطناعي، علوم الفضاء والاتصالات الفضائية.",
        "القطاعات: عرض القطاعات المستهدفة (الصناعي، التجاري، العقاري، الطبي، التعليم، اللوجستيات، الخدمي وغيرها).",
        "إنجازاتنا: إبراز الخبرات العملية وسجل الإنجازات.",
        "الفرص الاستثمارية: عرض فرص استثمارية مع نبذة تحليلية موجزة لكل فرصة.",
        "المركز المعرفي: محتوى معرفي ومقالات مهنية.",
        "الأسئلة الشائعة: إجابات واضحة لأكثر الاستفسارات شيوعاً.",
        "تواصل معنا: بيانات التواصل الكاملة ونموذج إرسال الاستفسارات.",
        "صفحات داعمة: تسجيل الدخول، إنشاء حساب، طلب عرض سعر، والتحويل بين اللغتين.",
    ]

    for item in items_ar:
        story.append(Paragraph(ar(f"• {item}"), body_style))
        story.append(Spacer(1, 4))

    story.extend(
        [
            Spacer(1, 10),
            Paragraph(ar("النتيجة"), heading_style),
            Paragraph(
                ar(
                    "الموقع يعكس صورة احترافية متكاملة للمكتب، ويسهّل وصول العملاء إلى الخدمات والمعلومات "
                    "وقنوات التواصل، بما يدعم التسويق الرقمي وبناء الثقة المؤسسية."
                ),
                body_style,
            ),
        ]
    )

    doc.build(story)


def build_english_pdf() -> None:
    doc = SimpleDocTemplate(
        str(EN_OUTPUT),
        pagesize=A4,
        rightMargin=2.2 * cm,
        leftMargin=2.2 * cm,
        topMargin=2.0 * cm,
        bottomMargin=2.0 * cm,
        title="Anany Website Project Description",
        author="Anany Audit & Review Office",
    )

    styles = getSampleStyleSheet()
    title_style = ParagraphStyle(
        "EnTitle",
        parent=styles["Title"],
        fontName="Arial-Bold",
        fontSize=19,
        leading=24,
        alignment=0,
    )
    heading_style = ParagraphStyle(
        "EnHeading",
        parent=styles["Heading2"],
        fontName="Arial-Bold",
        fontSize=14,
        leading=20,
        alignment=0,
    )
    body_style = ParagraphStyle(
        "EnBody",
        parent=styles["BodyText"],
        fontName="Arial",
        fontSize=11.5,
        leading=18,
        alignment=0,
    )

    story = [
        Paragraph("Anany Website Project Description", title_style),
        Spacer(1, 8),
        Paragraph("Formal Client Submission Document", body_style),
        Spacer(1, 18),
        Paragraph("Project Overview", heading_style),
        Paragraph(
            "The website (anany.eg) was delivered as a complete corporate and service platform "
            "for Anany Audit & Review Office, with a professional responsive interface and "
            "Arabic/English language support.",
            body_style,
        ),
        Spacer(1, 12),
        Paragraph("Total Core Pages", heading_style),
        Paragraph(
            "Implemented public pages: approximately 22 core pages (excluding internal/admin areas).",
            body_style,
        ),
        Spacer(1, 12),
        Paragraph("Pages and Scope", heading_style),
    ]

    items_en = [
        "Home: firm introduction, mission and values, service highlights, sectors, investment teaser, and contact form.",
        "About Us: office identity, professional background, and work methodology.",
        "Main Services: audit and assurance, tax services, corporate setup and restructuring, financial advisory, legal/arbitration services, and ISO training.",
        "ISO Specialized Pages (8 pages): quality, environment and energy, health and safety, food and agriculture, cybersecurity, innovation and digital transformation, AI standards, and space sciences.",
        "Industries: target sectors including industrial, commercial, real estate, healthcare, education, logistics, and service sectors.",
        "Achievements: track record and key accomplishments.",
        "Investment Opportunities: structured presentation of selected opportunities with concise insights.",
        "Knowledge Center: professional articles and knowledge content.",
        "FAQ: organized answers to common client questions.",
        "Contact: full communication details and inquiry form.",
        "Support Pages: login, register, request a quote, and language switching.",
    ]

    for item in items_en:
        story.append(Paragraph(f"• {item}", body_style))
        story.append(Spacer(1, 4))

    story.extend(
        [
            Spacer(1, 10),
            Paragraph("Outcome", heading_style),
            Paragraph(
                "The delivered website presents a strong professional image, improves client access "
                "to services and information, and strengthens digital visibility and institutional trust.",
                body_style,
            ),
        ]
    )

    doc.build(story)


if __name__ == "__main__":
    register_fonts()
    build_arabic_pdf()
    build_english_pdf()
    print(f"Created: {AR_OUTPUT}")
    print(f"Created: {EN_OUTPUT}")
