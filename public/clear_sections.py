import re

blade_path = r'c:\laragon\www\majesticbalitrip\resources\views\pages\public\⚡home.blade.php'

with open(blade_path, 'r', encoding='utf-8') as f:
    blade_content = f.read()

# Separate header content
header_end_idx = blade_content.find('</header>\n    </header>')
if header_end_idx == -1:
    header_end_idx = blade_content.find('</header>')

# Find scripts section
scripts_start_idx = blade_content.find("@push('scripts')")

if header_end_idx != -1 and scripts_start_idx != -1:
    header_end_str = blade_content[:header_end_idx + 21]
    scripts_str = blade_content[scripts_start_idx:]

    final_content = header_end_str + "\n\n" + scripts_str

    with open(blade_path, 'w', encoding='utf-8') as f:
        f.write(final_content)
    print("Cleaned home.blade.php")

scss_path = r'c:\laragon\www\majesticbalitrip\resources\sass\public\pages\_home.scss'
with open(scss_path, 'r', encoding='utf-8') as f:
    scss_content = f.read()

# Remove everything after the about section that was restored
match = re.search(r'// ABOUT SECTION', scss_content)
if match:
    final_scss = scss_content[:match.start()].rstrip() + '\n'
    with open(scss_path, 'w', encoding='utf-8') as f:
        f.write(final_scss)
    print("Cleaned _home.scss")
