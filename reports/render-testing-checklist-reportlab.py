from pathlib import Path

from reportlab.lib import colors
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import mm
from reportlab.platypus import (
    PageBreak,
    Paragraph,
    SimpleDocTemplate,
    Spacer,
    Table,
    TableStyle,
)


BASE_DIR = Path(__file__).resolve().parent
PDF_PATH = BASE_DIR / "coaching-app-full-testing-checklist.pdf"


styles = getSampleStyleSheet()
styles.add(ParagraphStyle(
    name="CoverTitle",
    parent=styles["Title"],
    fontSize=28,
    leading=34,
    textColor=colors.HexColor("#111827"),
    spaceAfter=14,
))
styles.add(ParagraphStyle(
    name="Section",
    parent=styles["Heading2"],
    fontSize=17,
    leading=22,
    textColor=colors.HexColor("#0056b3"),
    spaceBefore=6,
    spaceAfter=8,
))
styles.add(ParagraphStyle(
    name="Small",
    parent=styles["BodyText"],
    fontSize=9,
    leading=12,
    textColor=colors.HexColor("#475569"),
))
styles.add(ParagraphStyle(
    name="Cell",
    parent=styles["BodyText"],
    fontSize=8.5,
    leading=11,
))
styles.add(ParagraphStyle(
    name="CellBold",
    parent=styles["BodyText"],
    fontSize=8.5,
    leading=11,
    textColor=colors.HexColor("#0f172a"),
    fontName="Helvetica-Bold",
))


def p(text, style="Cell"):
    return Paragraph(str(text), styles[style])


def table(rows, widths):
    data = []
    for row in rows:
        data.append([p(cell, "CellBold" if idx == 1 and row != rows[0] else "Cell") for idx, cell in enumerate(row)])

    t = Table(data, colWidths=widths, repeatRows=1)
    t.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#0056b3")),
        ("TEXTCOLOR", (0, 0), (-1, 0), colors.white),
        ("FONTNAME", (0, 0), (-1, 0), "Helvetica-Bold"),
        ("FONTSIZE", (0, 0), (-1, 0), 8.5),
        ("GRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#d9e2ef")),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("LEFTPADDING", (0, 0), (-1, -1), 5),
        ("RIGHTPADDING", (0, 0), (-1, -1), 5),
        ("TOPPADDING", (0, 0), (-1, -1), 5),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
        ("ROWBACKGROUNDS", (0, 1), (-1, -1), [colors.white, colors.HexColor("#f8fafc")]),
    ]))
    return t


def section(title):
    return [PageBreak(), Paragraph(title, styles["Section"])]


feature_rows = {
    "Admin & Authentication": [
        ["□", "Login", "Admin, teacher, and student access their portals.", "Valid login, invalid password, inactive user, role-based redirect, logout.", "High"],
        ["□", "Admin Dashboard", "Shows overview of students, teachers, fees, attendance, and notifications.", "Counts, paid/pending fees, partial fee calculation, recent records, charts.", "High"],
        ["□", "Account Credentials", "Admin manages login details.", "Search users, update credentials, duplicate username validation, login after update.", "Medium"],
        ["□", "Status Management", "Admin activates or blocks users.", "Student status syncs with login user, teacher/admin status updates, self-block prevention.", "High"],
    ],
    "Student Management": [
        ["□", "Add Student", "Create coaching or computer-class students.", "Required fields, coaching class, computer course, username uniqueness, password creation.", "High"],
        ["□", "Auto Student ID", "Suggests next Student ID and Admission No.", "Next ID after last record, leading zeros, manual override, duplicate validation.", "High"],
        ["□", "Student Photo Upload", "Stores and displays student image.", "Upload JPG/PNG/WEBP, preview, display after create/update, fallback image.", "Medium"],
        ["□", "Edit Student", "Admin updates student details.", "Program type switching, nullable class/course logic, sibling group, image update.", "High"],
        ["□", "Student Import/Export", "Bulk manage student records.", "CSV template, valid import, duplicate handling, class resolution, export filters.", "Medium"],
        ["□", "Student Trash", "Soft-delete and restore students.", "Move to trash, restore, permanent delete, image cleanup, linked fees visibility.", "Medium"],
    ],
    "Teacher Management": [
        ["□", "Add Teacher", "Create teacher profile and login.", "Employee code, last employee reference, teacher type, username uniqueness, salary fields.", "High"],
        ["□", "Experience Validation", "Accepts numeric experience including leading zeros.", "Test 0, 09, 10, 80, 81, letters, empty value.", "High"],
        ["□", "Teacher Access Scope", "Limits teachers to assigned classes/students.", "Class access, computer student access, edit access, dashboard visibility.", "High"],
        ["□", "Teacher Salary", "Tracks teacher salary payments.", "Add payment, paid/pending status, payment mode/reference, history display.", "Medium"],
    ],
    "Fees, Partial Payments & Bills": [
        ["□", "Add Fee", "Creates student fee records.", "Amount, discount, month, payment type, notes, status, student photo display.", "High"],
        ["□", "Partial Payment", "Tracks partial paid amount and balance.", "Fee 1000, paid 400, balance 600, status Partial Paid, history entry.", "High"],
        ["□", "Fee Status Update", "Shows correct paid date and payment mode.", "Paid/partial/unpaid display, no false Fee not paid yet after payment.", "High"],
        ["□", "Bulk Fees", "Assigns common fee to selected students.", "Coaching class, computer students, paid/partial/unpaid, notification creation.", "Medium"],
        ["□", "Bill PDF Preview", "Generates PDF bill on demand.", "Admin preview, student preview, unpaid/partial balance, no permanent PDF storage.", "High"],
        ["□", "Bulk Bill ZIP", "Downloads selected bills as temporary ZIP.", "Select students, preview list, download ZIP, PDFs inside, temp files deleted.", "Medium"],
        ["□", "Email Student Bills", "Sends pending bill as HTML email.", "SMTP setup, missing email skip, pending bill only, contact details, error on failure.", "High"],
    ],
    "Attendance & Timetable": [
        ["□", "Admin Attendance", "Admin marks and reviews attendance.", "Date filter, class filter, computer attendance, present/absent/leave, duplicate updates.", "High"],
        ["□", "Teacher Attendance", "Teacher marks assigned students only.", "Current-day only, previous/future blocked, scope validation, dashboard notification.", "High"],
        ["□", "Timetable Creation", "Admin creates subject slots.", "Teacher selection, students filtered by teacher access, server validation.", "High"],
        ["□", "Student Timetable", "Student sees simple class details.", "Subject, teacher, timing, classmates list, no admin-only info.", "Medium"],
    ],
    "Student Portal": [
        ["□", "Student Dashboard", "Student sees profile summary and activity.", "Paid amount, pending balance, partial status, View Bill button, notifications.", "High"],
        ["□", "Student Fees", "Student tracks fee records.", "Paid, partial, unpaid, balance, payment mode, paid date, bill preview/download.", "High"],
        ["□", "Profile Update Request", "Student requests changes for admin approval.", "Status in red, pending replacement, admin approve/reject, notification.", "Medium"],
        ["□", "Read-only Restricted Fields", "Protects academic/contact data.", "Email, mobile, father number, class, course, duration, admission number read-only.", "High"],
    ],
    "Notifications, Maintenance & Error Pages": [
        ["□", "Notifications", "Shows system alerts by role.", "Admin/student/teacher notifications, action URLs, dropdown count.", "Medium"],
        ["□", "Maintenance Page", "Admin clears caches and bill files.", "Clear all/config/views/routes, delete stored bills, delete temp bills, success messages.", "Medium"],
        ["□", "Custom 404 Page", "Friendly missing-page response.", "Invalid URL, logo, Go Back, Login button, mobile layout.", "Low"],
        ["□", "Custom 403 Page", "Friendly unauthorized response.", "Restricted URL, access denied message, logout button, mobile layout.", "Low"],
    ],
}


def build_story():
    story = []
    story.append(Paragraph("Youth Group", styles["Heading1"]))
    story.append(Paragraph("Coaching Center & Computer Classes Management System", styles["Small"]))
    story.append(Spacer(1, 34))
    story.append(Paragraph("Full Application Testing Checklist", styles["CoverTitle"]))
    story.append(Paragraph(
        "Complete QA checklist for verifying admin, teacher, student, fee, bill, email, attendance, timetable, maintenance, and error-page functionality before production use.",
        styles["BodyText"],
    ))
    story.append(Spacer(1, 24))
    story.append(table([
        ["Item", "Details"],
        ["Document Type", "Functional testing checklist"],
        ["Prepared For", "Youth Group Coaching App"],
        ["Prepared Date", "26 May 2026"],
        ["Recommended Use", "Run before deployment and after every major update"],
    ], [45 * mm, 120 * mm]))

    story.extend(section("How To Use This Checklist"))
    story.append(Paragraph("Mark each row after testing. For failed items, write the bug, screenshot, user role, URL, and exact steps to reproduce.", styles["BodyText"]))
    story.append(Spacer(1, 8))
    story.append(table([
        ["Done", "Environment Item", "Expected Result"],
        ["□", "Run database migrations", "All new tables/columns exist, including partial fee payment columns and payment history table."],
        ["□", "Clear Laravel cache", "Latest routes, views, and .env values are active."],
        ["□", "SMTP setup", "Mail settings use Gmail SMTP or production SMTP, not log mailer."],
        ["□", "Storage cleanup", "Old bill PDFs/ZIPs are removed if not needed."],
    ], [14 * mm, 50 * mm, 101 * mm]))

    for title, rows in feature_rows.items():
        story.extend(section(title))
        story.append(table(
            [["Done", "Feature Name", "Use", "Test Points", "Priority"]] + rows,
            [12 * mm, 35 * mm, 39 * mm, 62 * mm, 17 * mm],
        ))

    story.extend(section("Production Readiness Checklist"))
    story.append(table([
        ["Done", "Area", "Checklist"],
        ["□", "Database", "Run all migrations, backup database, verify partial payment columns and payment history table."],
        ["□", "Mail", "Use SMTP mailer, fresh Gmail app password, test bill email to one student first."],
        ["□", "PDF", "Preview and download single bill, student bill, and bulk ZIP. Confirm PDFs are not permanently stored."],
        ["□", "Access Control", "Test admin, teacher, and student roles separately. Confirm blocked users cannot log in."],
        ["□", "Mobile UI", "Check dashboard, forms, fees, attendance, timetable, bill preview, and error pages on mobile width."],
        ["□", "Cleanup", "Use Maintenance page to remove old stored bills and clear caches after deployment."],
    ], [12 * mm, 38 * mm, 115 * mm]))
    story.append(Spacer(1, 12))
    story.append(Paragraph("Prepared for Youth Group Coaching App. Keep this PDF with release notes and retest failed items before going live.", styles["Small"]))
    return story


def footer(canvas, doc):
    canvas.saveState()
    canvas.setFont("Helvetica", 8)
    canvas.setFillColor(colors.HexColor("#64748b"))
    canvas.drawString(18 * mm, 10 * mm, "Youth Group Coaching App - Full Testing Checklist")
    canvas.drawRightString(192 * mm, 10 * mm, f"Page {doc.page}")
    canvas.restoreState()


doc = SimpleDocTemplate(
    str(PDF_PATH),
    pagesize=A4,
    rightMargin=16 * mm,
    leftMargin=16 * mm,
    topMargin=16 * mm,
    bottomMargin=16 * mm,
)
doc.build(build_story(), onFirstPage=footer, onLaterPages=footer)
print(PDF_PATH)
