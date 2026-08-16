import type { Metadata } from 'next';
import Link from 'next/link';
import './globals.css';

export const metadata: Metadata = {
  title: 'Liberty',
  description: 'Atendimento por IA, funil e agenda.',
};

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="pt-BR">
      <body>
        <header className="topo">
          <span className="marca">
            Liberty <span className="v">v2</span>
          </span>
          <nav className="nav">
            <Link href="/">Funil</Link>
            <Link href="/conversas">Conversas</Link>
            <Link href="/followup">Follow-up</Link>
          </nav>
        </header>
        <main className="conteudo">{children}</main>
      </body>
    </html>
  );
}
