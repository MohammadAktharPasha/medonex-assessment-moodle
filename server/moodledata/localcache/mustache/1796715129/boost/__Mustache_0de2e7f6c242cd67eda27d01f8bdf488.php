<?php

class __Mustache_0de2e7f6c242cd67eda27d01f8bdf488 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<aside class="kopere_dashboard-php-security-notice" role="alert"
';
        $buffer .= $indent . '       aria-labelledby="kopere-dashboard-php-security-title">
';
        $buffer .= $indent . '    <span class="kopere_dashboard-php-security-symbol" aria-hidden="true">!</span>
';
        $buffer .= $indent . '    <div class="kopere_dashboard-php-security-content">
';
        $buffer .= $indent . '        <span class="kopere_dashboard-php-security-label">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->section49ff41ff2ee73484ff36d0d30d88c3a4($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </span>
';
        $buffer .= $indent . '        <h2 id="kopere-dashboard-php-security-title">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->sectionA414cd807c7828fb3eb702517425c24c($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </h2>
';
        $buffer .= $indent . '        <p>';
        $value = $this->resolveValue($context->find('php_security_description'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '</p>
';
        $buffer .= $indent . '        <p class="kopere_dashboard-php-security-cves">CVE-2026-109618 &middot; CVE-2026-109619</p>
';
        $buffer .= $indent . '        <a href="https://www.php.net/archive/2026.php#2026-10-21-5"
';
        $buffer .= $indent . '           target="_blank" rel="noopener noreferrer">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->section801a11034123855a07037a57d82e2679($context, $indent, $value);
        $buffer .= ' &#8599;
';
        $buffer .= $indent . '        </a>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '    <form class="kopere_dashboard-php-security-dismiss" method="post" action="';
        $value = $this->resolveValue($context->find('php_security_dismiss_url'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '        <input type="hidden" name="sesskey" value="';
        $value = $this->resolveValue($context->find('php_security_sesskey'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '        <input type="hidden" name="dismissphpsecuritynotice" value="1">
';
        $buffer .= $indent . '        <button type="submit" title="';
        $value = $context->find('str');
        $buffer .= $this->sectionAe2cbf49a75c2d1fa147b653a4f7267b($context, $indent, $value);
        $buffer .= '"
';
        $buffer .= $indent . '                aria-label="';
        $value = $context->find('str');
        $buffer .= $this->sectionAe2cbf49a75c2d1fa147b653a4f7267b($context, $indent, $value);
        $buffer .= '">&times;</button>
';
        $buffer .= $indent . '    </form>
';
        $buffer .= $indent . '</aside>
';

        return $buffer;
    }

    private function section49ff41ff2ee73484ff36d0d30d88c3a4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'php_security_notice_label, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'php_security_notice_label, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA414cd807c7828fb3eb702517425c24c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'php_security_notice_title, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'php_security_notice_title, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section801a11034123855a07037a57d82e2679(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'php_security_notice_details, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'php_security_notice_details, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionAe2cbf49a75c2d1fa147b653a4f7267b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'php_security_notice_dismiss, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'php_security_notice_dismiss, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
