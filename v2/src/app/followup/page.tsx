import Link from 'next/link';
import { elegiveisFollowUp, listarContatos } from '@/lib/dados';
import { estagio } from '@/lib/funil';

export const dynamic = 'force-dynamic';

/** A régua: cada degrau dispara após N minutos de silêncio do lead. */
const REGUA = [
  { minutos: 30, canal: 'texto', conteudo: 'Oi! Vi que você não respondeu. Ainda quer entender como funciona?' },
  { minutos: 240, canal: 'áudio', conteudo: 'Áudio da mentora contando o caso da Fernanda' },
  { minutos: 1440, canal: 'texto', conteudo: 'Separei um horário pra você amanhã. Consigo segurar até hoje à noite.' },
  { minutos: 4320, canal: 'texto', conteudo: 'Última tentativa por aqui. Posso te chamar quando abrir nova turma?' },
];

const silencioEmMin = (iso: string | null) =>
  iso ? Math.round((Date.now() - new Date(iso).getTime()) / 60000) : 0;

const fmt = (min: number) =>
  min < 60 ? `${min} min` : min < 1440 ? `${Math.round(min / 60)} h` : `${Math.round(min / 1440)} d`;

export default function FollowUp() {
  const naRegua = elegiveisFollowUp();
  const fora = listarContatos().filter((c) => !naRegua.some((n) => n.id === c.id));

  return (
    <>
      <div className="cab">
        <p className="eyebrow">Follow-up</p>
        <h1>A régua</h1>
        <p>
          Quem parou de responder volta a ser trabalhado. Quem agendou sai da régua — e um
          no-show devolve o lead para ela.
        </p>
      </div>

      <div className="split" style={{ gridTemplateColumns: '1fr 340px' }}>
        <section className="painel">
          <div className="painel-cab">Na régua agora · {naRegua.length}</div>
          <div className="lista-conv">
            {naRegua.map((c) => {
              const silencio = silencioEmMin(c.ultima_mensagem_em);
              const proximo = REGUA.find((d) => d.minutos > silencio);
              const vencidos = REGUA.filter((d) => d.minutos <= silencio).length;
              return (
                <Link key={c.id} href={`/conversas/${c.id}`} className="item-conv">
                  <span className="l1">
                    <span className="nome">{c.nome}</span>
                    <span className="tag">{estagio(c.estagio).nome}</span>
                    <span className="qd">silêncio {fmt(silencio)}</span>
                  </span>
                  <span className="prev">
                    {vencidos > 0 && `${vencidos} degrau(s) já disparado(s) · `}
                    {proximo
                      ? `próximo em ${fmt(proximo.minutos - silencio)}: ${proximo.conteudo}`
                      : 'régua esgotada — ciclo encerrado'}
                  </span>
                </Link>
              );
            })}
            {naRegua.length === 0 && <p className="vazio">Ninguém na régua no momento.</p>}
          </div>

          <div className="painel-cab" style={{ borderTop: '1px solid var(--hair)' }}>
            Fora da régua · {fora.length}
          </div>
          <div className="lista-conv">
            {fora.map((c) => (
              <Link key={c.id} href={`/conversas/${c.id}`} className="item-conv">
                <span className="l1">
                  <span className="nome">{c.nome}</span>
                  <span className="qd">{estagio(c.estagio).nome}</span>
                </span>
                <span className="prev">
                  {c.atendente
                    ? `atendimento humano com ${c.atendente}`
                    : c.conversa_resolvida
                      ? 'conversa resolvida'
                      : 'perseguição desligada'}
                </span>
              </Link>
            ))}
          </div>
        </section>

        <aside className="painel">
          <div className="painel-cab">Degraus configurados</div>
          <div className="painel-corpo">
            {REGUA.map((d, i) => (
              <div key={i} className="ficha-linha" style={{ alignItems: 'flex-start' }}>
                <span className="k">{fmt(d.minutos)}</span>
                <span className="v" style={{ fontSize: '.82rem' }}>
                  {d.conteudo}
                  <br />
                  <span className="quem mono" style={{ fontSize: '.66rem', color: 'var(--muted)' }}>
                    {d.canal}
                  </span>
                </span>
              </div>
            ))}
            <div className="aviso">
              No sistema antigo o ciclo <b>nunca encerrava</b>, então cada mensagem só era
              enviada uma vez na vida do lead. Aqui o ciclo fecha — e um no-show reabre a régua
              do zero.
            </div>
          </div>
        </aside>
      </div>
    </>
  );
}
