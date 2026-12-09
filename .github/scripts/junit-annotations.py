"""Transforma as falhas do relatório JUnit do Pest em anotações do GitHub Actions."""
import sys
import xml.etree.ElementTree as ET


def esc(texto: str) -> str:
    return texto.replace('%', '%25').replace('\r', '%0D').replace('\n', '%0A')


raiz = ET.parse(sys.argv[1]).getroot()
for caso in raiz.iter('testcase'):
    for tipo in ('failure', 'error'):
        for falha in caso.findall(tipo):
            texto = (falha.text or falha.get('message') or '').strip()[:1500]
            titulo = f"{caso.get('class', '')} :: {caso.get('name', '')}"[:200]
            print(f"::error file={caso.get('file', '')},title={esc(titulo)}::{esc(texto)}")
