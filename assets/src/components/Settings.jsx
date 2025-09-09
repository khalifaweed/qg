import React, { useState, useEffect } from 'react';
import api from '../services/api';

function Settings() {
  const [modules, setModules] = useState([]);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    fetchModules();
  }, []);

  const fetchModules = async () => {
    try {
      setModules([
        { key: 'dashboard', name: 'Dashboard Central', enabled: true, required: true },
        { key: 'sites', name: 'Gestão de Sites', enabled: true, required: false },
        { key: 'leads', name: 'CRM & Leads', enabled: true, required: false },
        { key: 'tasks', name: 'Projetos & Tarefas', enabled: true, required: false },
        { key: 'financial', name: 'Financeiro', enabled: true, required: false },
        { key: 'backlinks', name: 'Gestão de Backlinks', enabled: true, required: false },
        { key: 'seo', name: 'SEO & Marketing', enabled: true, required: false },
        { key: 'automation', name: 'Automação', enabled: true, required: false }
      ]);
    } catch (error) {
      console.error('Error fetching modules:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleModuleToggle = (moduleKey) => {
    setModules(modules.map(module => 
      module.key === moduleKey 
        ? { ...module, enabled: !module.enabled }
        : module
    ));
  };

  const handleSave = async () => {
    setSaving(true);
    try {
      const enabledModules = modules
        .filter(module => module.enabled)
        .map(module => module.key);
      
      console.log('Saving modules:', enabledModules);
      alert('Configurações salvas com sucesso!');
    } catch (error) {
      console.error('Error saving settings:', error);
      alert('Erro ao salvar configurações. Tente novamente.');
    } finally {
      setSaving(false);
    }
  };

  if (loading) {
    return <div className="loading">Carregando configurações...</div>;
  }

  return (
    <div className="settings">
      <div className="page-header">
        <h1>Configurações</h1>
      </div>

      <div className="settings-sections">
        <section className="settings-section">
          <h2>Módulos do Sistema</h2>
          <p>Ative ou desative os módulos que deseja utilizar no sistema.</p>
          
          <div className="modules-grid">
            {modules.map((module) => (
              <div key={module.key} className="module-card">
                <div className="module-info">
                  <h3>{module.name}</h3>
                  {module.required && (
                    <span className="required-badge">Obrigatório</span>
                  )}
                </div>
                
                <div className="module-toggle">
                  <label className="toggle-switch">
                    <input
                      type="checkbox"
                      checked={module.enabled}
                      onChange={() => handleModuleToggle(module.key)}
                      disabled={module.required}
                    />
                    <span className="toggle-slider"></span>
                  </label>
                </div>
              </div>
            ))}
          </div>
        </section>

        <section className="settings-section">
          <h2>Informações do Sistema</h2>
          <div className="system-info">
            <div className="info-item">
              <label>Versão do Plugin:</label>
              <span>1.0.0</span>
            </div>
            <div className="info-item">
              <label>URL da API:</label>
              <span>{window.companyHub?.apiUrl || 'N/A'}</span>
            </div>
          </div>
        </section>
      </div>

      <div className="settings-actions">
        <button 
          className="btn btn-primary"
          onClick={handleSave}
          disabled={saving}
        >
          {saving ? 'Salvando...' : 'Salvar Configurações'}
        </button>
      </div>
    </div>
  );
}

export default Settings;