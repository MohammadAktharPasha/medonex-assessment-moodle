<?php

class __Mustache_6c1f8d0e4d1a73bfff9d9bbd134495db extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<aside class="mcp-promo" aria-labelledby="local_kopere_proctoring-mcp-title">
';
        $buffer .= $indent . '    <div class="mcp-promo__icon" aria-hidden="true">MCP</div>
';
        $buffer .= $indent . '    <div class="mcp-promo__content">
';
        $buffer .= $indent . '        <span class="mcp-promo__badge">';
        $value = $context->find('str');
        $buffer .= $this->section57824deaecd8a7f5b1af8124fd320ab6($context, $indent, $value);
        $buffer .= '</span>
';
        $buffer .= $indent . '        <h3 id="local_kopere_proctoring-mcp-title">';
        $value = $context->find('str');
        $buffer .= $this->section1a55dc4235ba37735965e74a8e7787b4($context, $indent, $value);
        $buffer .= '</h3>
';
        $buffer .= $indent . '        <p>';
        $value = $context->find('str');
        $buffer .= $this->sectionC6ef446133af4ecf4b24938719e2ac0a($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '        <ul>
';
        $buffer .= $indent . '            <li>';
        $value = $context->find('str');
        $buffer .= $this->section9e5bc104419dc9333b8044d602899e71($context, $indent, $value);
        $buffer .= '</li>
';
        $buffer .= $indent . '            <li>';
        $value = $context->find('str');
        $buffer .= $this->sectionCb430f3ce8482af380d42dfe4cfef74f($context, $indent, $value);
        $buffer .= '</li>
';
        $buffer .= $indent . '            <li>';
        $value = $context->find('str');
        $buffer .= $this->section5c7393b55d9ce96ffa054e54e640b65c($context, $indent, $value);
        $buffer .= '</li>
';
        $buffer .= $indent . '        </ul>
';
        $buffer .= $indent . '        <a class="mcp-promo__link" href="https://eduardokrausme.github.io/moodle-local_mcp/"
';
        $buffer .= $indent . '           target="_blank" rel="noopener noreferrer">';
        $value = $context->find('str');
        $buffer .= $this->sectionB41d60d9156193c2b862f2ba5186f07a($context, $indent, $value);
        $buffer .= ' &#8599;</a>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '    <div class="mcp-promo__close">
';
        $buffer .= $indent . '        <button class="mcp-promo__dismiss" type="submit"
';
        $buffer .= $indent . '            formaction="';
        $value = $this->resolveValue($context->find('mcp_banner_dismiss_url'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '" formmethod="post" formnovalidate
';
        $buffer .= $indent . '            name="dismiss_mcp_banner" value="1"
';
        $buffer .= $indent . '            aria-label="';
        $value = $context->find('str');
        $buffer .= $this->sectionDd1f8ea8f967cb5b3cb4b69816c67f60($context, $indent, $value);
        $buffer .= '"
';
        $buffer .= $indent . '            title="';
        $value = $context->find('str');
        $buffer .= $this->sectionDd1f8ea8f967cb5b3cb4b69816c67f60($context, $indent, $value);
        $buffer .= '">&times;</button>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</aside>
';

        return $buffer;
    }

    private function section57824deaecd8a7f5b1af8124fd320ab6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'mcp_banner_badge,local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'mcp_banner_badge,local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1a55dc4235ba37735965e74a8e7787b4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'mcp_banner_title,local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'mcp_banner_title,local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC6ef446133af4ecf4b24938719e2ac0a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'mcp_banner_description,local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'mcp_banner_description,local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9e5bc104419dc9333b8044d602899e71(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'mcp_banner_benefit_discovery,local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'mcp_banner_benefit_discovery,local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCb430f3ce8482af380d42dfe4cfef74f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'mcp_banner_benefit_security,local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'mcp_banner_benefit_security,local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5c7393b55d9ce96ffa054e54e640b65c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'mcp_banner_benefit_control,local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'mcp_banner_benefit_control,local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB41d60d9156193c2b862f2ba5186f07a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'mcp_banner_cta,local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'mcp_banner_cta,local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionDd1f8ea8f967cb5b3cb4b69816c67f60(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'mcp_banner_dismiss,local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'mcp_banner_dismiss,local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
