import Lista from './Lista';

export const dynamic = 'force-dynamic';

export default function Conversas() {
  return (
    <div className="split">
      <Lista />
      <section className="painel">
        <div className="painel-cab">Conversa</div>
        <p className="vazio">Escolha uma conversa à esquerda para abrir.</p>
      </section>
      <aside className="painel">
        <div className="painel-cab">Ficha do lead</div>
        <p className="vazio">Nenhum lead selecionado.</p>
      </aside>
    </div>
  );
}
