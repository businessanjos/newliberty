import Link from 'next/link';
import { listarContatos, ultimaMensagemDe } from '@/lib/dados';

function haQuanto(iso: string | null) {
  if (!iso) return '';
  const min = Math.round((Date.now() - new Date(iso).getTime()) / 60000);
  if (min < 60) return `${Math.max(min, 1)}min`;
  const h = Math.round(min / 60);
  return h < 48 ? `${h}h` : `${Math.round(h / 24)}d`;
}

export default function Lista({ ativo }: { ativo?: number }) {
  const contatos = listarContatos();
  return (
    <aside className="painel">
      <div className="painel-cab">Conversas · {contatos.length}</div>
      <div className="lista-conv">
        {contatos.map((c) => {
          const u = ultimaMensagemDe(c.id);
          return (
            <Link
              key={c.id}
              href={`/conversas/${c.id}`}
              className={`item-conv${ativo === c.id ? ' ativo' : ''}`}
            >
              <span className="l1">
                <span className="nome">{c.nome}</span>
                <span className="qd">{haQuanto(c.ultima_mensagem_em)}</span>
              </span>
              <span className="prev">{u ? u.texto : 'Sem mensagens'}</span>
            </Link>
          );
        })}
      </div>
    </aside>
  );
}
