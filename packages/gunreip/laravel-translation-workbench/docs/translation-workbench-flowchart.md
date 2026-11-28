```mermaid
---
title: Translation-Workbench
---
flowchart TD
    runNewScan(["Run new scan"]) --> runScan["Modal · Run scan"]
    subgraph Modal: Run new scan
        runScan --> saveScan["Save scan results to database"]
        runScan --> previewScan["Preview scan"]
        previewScan --> scanPreview["Scan-Vorschau · Ergebnisse noch ungespeichert"]
        scanPreview --> saveScan
        saveScan --> scanSaved["Scan saved"]
        scanSaved --> showResults["Show scan results"]
    end
    subgraph Modal: Show results
    showResults --> scanResults(["Modal · Scan results"])
    end
```
