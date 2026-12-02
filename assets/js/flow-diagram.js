// Flow diagrams: renders Mermaid source from docs/ on the dashboard flow pages.
// Required hook: .js-component-flow-diagram on a <pre> holding the diagram text.
// Needs assets/vendor/mermaid/mermaid.min.js loaded first (global `mermaid`).
// Uses the ELK layout (assets/vendor/mermaid-layout-elk) for orthogonal edges; falls back to dagre.
(() => {
  const diagrams = document.querySelectorAll('.js-component-flow-diagram');
  if (!diagrams.length || !window.mermaid) return;

  const elk_url = new URL(
    '../vendor/mermaid-layout-elk/mermaid-layout-elk.esm.min.mjs',
    document.currentScript.src,
  ).href;

  const load_elk = async () => {
    try {
      const { default: elk_layouts } = await import(elk_url);
      window.mermaid.registerLayoutLoaders(elk_layouts);
      return true;
    } catch (error) {
      console.warn('Flow diagram: ELK layout unavailable, using default layout.', error);
      return false;
    }
  };

  // Stop Mermaid's own load-time render (the <pre> has the `mermaid` class) while ELK loads.
  window.mermaid.initialize({ startOnLoad: false });

  const render = async () => {
    const has_elk = await load_elk();

    window.mermaid.initialize({
      startOnLoad: false,
      // Diagram text comes from our own docs; loose allows the click links to demo screens.
      securityLevel: 'loose',
      theme: 'base',
      layout: has_elk ? 'elk' : 'dagre',
      // Loops break where the doc writes them: an edge to an earlier-listed node is the one drawn going back up.
      elk: { cycleBreakingStrategy: 'MODEL_ORDER' },
      themeVariables: {
        fontFamily: 'Poppins, sans-serif',
        fontSize: '14px',
        primaryColor: '#ffffff',
        primaryBorderColor: '#d1d5db',
        primaryTextColor: '#111827',
        lineColor: '#9ca3af',
        clusterBkg: '#f9fafb',
        clusterBorder: '#e5e7eb',
        edgeLabelBackground: '#ffffff',
      },
      // ELK routes edges with right-angle bends; linear keeps them sharp. Dagre needs step for the same look.
      flowchart: { useMaxWidth: false, curve: has_elk ? 'linear' : 'step' },
    });

    await window.mermaid.run({ nodes: diagrams });
  };

  render();
})();
