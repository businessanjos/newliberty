import Link from 'next/link';
import { ESTAGIOS } from '@/lib/funil';
import { listarContatos, ultimaMensagemDe, tagsDo, contagemPorEstagio } from '@/lib/dados';

export const dynamic = 'force-dynamic';

function classeTag(nome: string) {
  if (nome === 'QUENTE') return 'tag quente';
  if (nome === 'MORNO') return 'tag morno';
  if (nome === 'FRIO') return 'tag frio';
  return 'tag';
}

export default function Funil() {
  const contatos = listarContatos();
  const contagem = contagemPorEstagio();

  return (
    <>
      <div className="cab">
        <p className="eyebrow">Funil</p>
        <h1>Quadro de leads</h1>
        <p>
          Cada coluna mostra quem move o card: automático por volume de mensagens, a IA por
          chamada de ferramenta, ou uma pessoa.
        </p>
      </div>

      <div className="quadro">
        {ESTAGIOS.map((e) => {
          const daColuna = contatos.filter((c) => c.estagio === e.id);
          return (
            <section
              key={e.id}
              className="coluna"
              style={{ ['--c' as string]: `var(--${e.cor})` }}
            >
              <header className="coluna-cab">
                <span className="pip" />
                <span className="nm">{e.nome}</span>
                <span className="dono">{e.dono}</span>
                <span className="ct">{contagem[e.id] ?? 0}</span>
              </header>

              <div className="cards">
                {daColuna.map((c) => {
                  const ultima = ultimaMensagemDe(c.id);
                  const tags = tagsDo(c.id).filter((t) => t.tipo === 'classificação');
                  return (
                    <Link key={c.id} href={`/conversas/${c.id}`} className="card">
                      <div className="nome">{c.nome}</div>
                      <div className="meta">
                        {c.cidade} · {c.telefone.replace('+55 ', '')}
                      </div>
                      {ultima && <div className="prev">{ultima.texto}</div>}
                      <div className="rodape">
                        {tags.map((t) => (
                          <span key={t.nome} className={classeTag(t.nome)}>
                            {t.nome}
                          </span>
                        ))}
                        <span className={`robo ${c.atendente ? 'humano' : 'ia'}`}>
                          {c.atendente ? c.atendente : 'IA'}
                        </span>
                        <span className="medidor">
                          <span className="barra">
                            <i style={{ width: `${c.score}%` }} />
                          </span>
                          <span className="num">{c.score}</span>
                        </span>
                      </div>
                    </Link>
                  );
                })}
                {daColuna.length === 0 && (
                  <p className="vazio" style={{ padding: '1rem .5rem', fontSize: '.78rem' }}>
                    Nenhum lead aqui
                  </p>
                )}
              </div>
            </section>
          );
        })}
      </div>
    </>
  );
}
