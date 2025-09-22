a) Finalidade da BoletoInterface:
Define o contrato que todos os tipos de boleto devem seguir (métodos gerarCodigoBarras(), validar() e renderizar($formato)). Garante que qualquer implementação possa ser usada de forma polimórfica (type-hinting, testes, coleções de boletos heterogêneas) e impõe consistência entre bancos.

b) Por que BoletoAbstrato é abstract:
Ela declara métodos abstratos (renderizarHtml(), renderizarPdf()) e fornece lógica comum (ex.: renderizar()). Como contém métodos que não têm implementação, deve ser abstract. Se não fosse abstrata, seria obrigado a implementar todos os métodos abstratos ou o PHP daria erro — e perderíamos a possibilidade de usar a classe como base reutilizável.

c) Vantagem de renderizar() delegar para métodos abstratos:
É o Template Method: a lógica comum (decidir formato) fica numa só função, e as subclasses implementam a parte específica (HTML/PDF). Isso aumenta reuso, evita duplicação e facilita manutenção (mudança em renderizar() afeta todos os boletos sem tocar em cada subclasse).